<?php

declare(strict_types=1);

namespace VPNDetection\WordPress\Areas;

use VPNDetection\WordPress\Detector;
use VPNDetection\WordPress\Settings;
use VPNDetection\WordPress\Store;

defined('ABSPATH') || exit;

/**
 * Contact forms: Contact Form 7, which refuses a submission it is told is spam and logs why, and
 * WPForms, Fluent Forms, Forminator, Ninja Forms and Formidable Forms, which show the form's own error.
 */
final class Forms
{
    /**
     * The requests with which a form's PayPal button starts a payment, before the form is sent. PayPal bills a
     * subscription once the buyer approves it, so refusing the entry alone would leave them paying for nothing.
     */
    private const PAYMENT_STEPS = [
        'wpforms_paypal_commerce_create_order',
        'wpforms_paypal_commerce_create_subscription',
        'wpforms_paypal_commerce_subscription_processor_create',
        'frm_paypal_create_order',
        'frm_paypal_create_subscription',
    ];

    public function __construct(private readonly Settings $settings, private readonly Detector $detector)
    {
    }

    /** Whether any form plugin this area knows is active. */
    public static function available(): bool
    {
        return defined('WPCF7_VERSION') || function_exists('wpforms') || defined('FLUENTFORM_VERSION')
            || defined('FORMINATOR_VERSION') || function_exists('Ninja_Forms') || function_exists('load_formidable_forms');
    }

    public function register(): void
    {
        add_filter('wpcf7_spam', [$this, 'contactForm7'], 99, 2);
        add_filter('wpforms_process_initial_errors', [$this, 'wpforms'], 99, 2);
        add_filter('fluentform/validation_errors', [$this, 'fluentForms'], 99, 3);
        add_filter('forminator_custom_form_submit_errors', [$this, 'forminator'], 99, 2);
        add_filter('ninja_forms_submit_data', [$this, 'ninjaForms'], 99);
        add_filter('frm_validate_entry', [$this, 'formidable'], 99, 2);
        foreach (self::PAYMENT_STEPS as $step) {
            // Ahead of the form builder's own at 10, which ends the request.
            add_action('wp_ajax_' . $step, [$this, 'payment'], 1);
            add_action('wp_ajax_nopriv_' . $step, [$this, 'payment'], 1);
        }
    }

    /**
     * @param mixed $spam
     * @param mixed $submission
     * @return mixed
     */
    public function contactForm7($spam, $submission = null)
    {
        if ($spam === true) {
            return $spam;
        }
        $form = is_object($submission) && method_exists($submission, 'get_contact_form') ? $submission->get_contact_form() : null;
        $title = is_object($form) && method_exists($form, 'title') ? (string) $form->title() : '';
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict === null || !$verdict->enforced()) {
            return $spam;
        }
        if (is_object($submission) && method_exists($submission, 'add_spam_log')) {
            $submission->add_spam_log([
                'agent' => 'vpndetection',
                'reason' => sprintf(
                    /* translators: %s: what the visitor's connection was, such as "VPNs (nordvpn)". */
                    __('Sent through %s.', 'vpndetection'),
                    $verdict->describe(),
                ),
            ]);
        }
        return true;
    }

    /**
     * @param mixed $errors
     * @param mixed $form
     * @return mixed
     */
    public function wpforms($errors, $form)
    {
        if (!is_array($errors) || !is_array($form) || !isset($form['id'])) {
            return $errors;
        }
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared by its hash alone; WPForms checks its own token.
        $fields = isset($_POST['wpforms']['fields']) ? wp_unslash($_POST['wpforms']['fields']) : [];
        if (self::subscribed('wpforms', (int) $form['id'], is_array($fields) ? array_column($fields, 'subscriptionID') : [])) {
            return $errors;
        }
        $title = (string) ($form['settings']['form_title'] ?? '');
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict !== null && $verdict->enforced()) {
            $errors[$form['id']]['header'] = esc_html($this->settings->message($verdict));
        }
        return $errors;
    }

    /**
     * Fluent Forms raises any error before it stores the entry or sends a notification, and shows one
     * keyed to no field above the form, as HTML. Marking the entry spam instead would still notify.
     *
     * @param mixed $errors
     * @param mixed $data
     * @param mixed $form
     * @return mixed
     */
    public function fluentForms($errors, $data = null, $form = null)
    {
        if (!is_array($errors) || !is_object($form)) {
            return $errors;
        }
        $title = isset($form->title) ? (string) $form->title : '';
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict !== null && $verdict->enforced()) {
            $errors['_vpndetection'] = esc_html($this->settings->message($verdict));
        }
        return $errors;
    }

    /**
     * Forminator shows an error it is handed beside the field it names, and one naming no field nowhere, so the
     * message goes as the exception Forminator itself refuses a form with, before it stores the entry or a file.
     * Its sign-in forms come through here too, before the password is read, and are the sign-in area's to judge.
     *
     * @param mixed $errors
     * @param mixed $formId
     * @return mixed
     * @throws \Exception With the message Forminator shows above the form.
     */
    public function forminator($errors, $formId = 0)
    {
        $form = \Forminator_API::get_form((int) $formId);
        $settings = is_object($form) && isset($form->settings) && is_array($form->settings) ? $form->settings : [];
        if (($settings['form-type'] ?? '') === 'login') {
            return $errors;
        }
        // The post's title is the name as a slug.
        $verdict = $this->detector->judge('forms', ['form' => (string) ($settings['formName'] ?? '')]);
        if ($verdict !== null && $verdict->enforced()) {
            throw new \Exception(esc_html($this->settings->message($verdict)));
        }
        return $errors;
    }

    /**
     * Ninja Forms has a place for an error on the whole form but reads none from this filter, so a refusal is the
     * answer itself, in the shape its script shows, before any of the form's actions stores or mails the entry.
     *
     * @param mixed $data
     * @return mixed
     */
    public function ninjaForms($data)
    {
        if (!is_array($data) || !isset($data['id'])) {
            return $data;
        }
        $title = (string) \Ninja_Forms()->form((int) $data['id'])->get()->get_setting('title');
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict !== null && $verdict->enforced()) {
            wp_send_json([
                'data' => [],
                'errors' => ['form' => ['vpndetection' => esc_html($this->settings->message($verdict))]],
                'debug' => [],
            ]);
        }
        return $data;
    }

    /**
     * Formidable Forms shows an error that names no field above the form. It checks an entry that staff edit, or that
     * another service sends over the REST API, with the same filter, and neither is a visitor's.
     *
     * @param mixed $errors
     * @param mixed $values
     * @return mixed
     */
    public function formidable($errors, $values = null)
    {
        if (!is_array($errors) || (is_admin() && !wp_doing_ajax()) || (defined('REST_REQUEST') && REST_REQUEST)) {
            return $errors;
        }
        $id = is_array($values) ? (int) ($values['form_id'] ?? 0) : 0;
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Formidable's own field, read after its own checks.
        $subscription = isset($_POST['paypal_subscription_id']) ? sanitize_text_field(wp_unslash($_POST['paypal_subscription_id'])) : '';
        if (self::subscribed('formidable', $id, [$subscription])) {
            return $errors;
        }
        $title = (string) \FrmForm::getName($id);
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict !== null && $verdict->enforced()) {
            $errors['vpndetection'] = esc_html($this->settings->message($verdict));
        }
        return $errors;
    }

    /** Refuses a buyer before PayPal asks them to approve anything, with the error the form's own script shows. */
    public function payment(): void
    {
        if ($this->settings->action('forms') === 'off') {
            return;
        }
        $wpforms = str_contains((string) current_action(), '_wpforms_');
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- only says which form it is; the form builder checks its nonce next.
        if ($wpforms) {
            $id = isset($_POST['wpforms']['id']) ? absint($_POST['wpforms']['id']) : 0;
            $title = self::wpformsTitle($id);
        } else {
            $id = isset($_POST['form_id']) ? absint($_POST['form_id']) : 0;
            $title = class_exists('FrmForm') ? (string) \FrmForm::getName($id) : '';
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing
        $verdict = $this->detector->judge('forms', ['form' => $title]);
        if ($verdict !== null && $verdict->enforced()) {
            $message = $this->settings->message($verdict);
            // WPForms prints the error as HTML and Formidable as text, where an entity would show.
            wp_send_json_error($wpforms ? esc_html($message) : $message);
        }
        if (str_ends_with((string) current_action(), '_create_subscription')) {
            self::keepSubscription($wpforms ? 'wpforms' : 'formidable', $id);
        }
    }

    /**
     * Keeps the ID of the subscription that the form builder goes on to answer this buyer with. PayPal bills it once
     * they approve, and the form that follows can come from another network, so its entry is not judged again.
     */
    private static function keepSubscription(string $builder, int $form): void
    {
        ob_start(static function (string $answer) use ($builder, $form): string {
            $data = json_decode($answer, true)['data'] ?? null;
            $id = $data['subscriptionID'] ?? $data['id'] ?? null;
            if (is_string($id) && $id !== '') {
                (new Store())->set(self::subscriptionKey($builder, $form, $id), 1, DAY_IN_SECONDS);
            }
            return $answer;
        });
    }

    /**
     * Whether an entry carries a subscription whose buyer passed when they pressed this form's PayPal button.
     *
     * @param array<mixed> $ids
     */
    private static function subscribed(string $builder, int $form, array $ids): bool
    {
        foreach ($ids as $id) {
            if (is_string($id) && $id !== '' && (new Store())->get(self::subscriptionKey($builder, $form, $id)) !== null) {
                return true;
            }
        }
        return false;
    }

    private static function subscriptionKey(string $builder, int $form, string $id): string
    {
        return 'subscription_' . md5("{$builder}/{$form}/{$id}");
    }

    private static function wpformsTitle(int $id): string
    {
        $form = function_exists('wpforms_decode') ? wpforms_decode(get_post_field('post_content', $id)) : null;
        return is_array($form) ? (string) ($form['settings']['form_title'] ?? '') : '';
    }
}
