<?php
global $user;
$is_user_profile = is_page(36);
$dsf_consent_value = get_user_meta($user->ID)['dsf_consent'][0] == 1 ? '1' : '0';
?>

<form id="update-user-form" enctype="multipart/form-data" method="POST" action="<?php echo admin_url('admin-ajax.php') ?>">
    <div class="form-field-wrapper two-col">
        <span class="form-field text-field">
            <span class="form-field-inner">
                <input type="text" class="text-field-input" id="user-firstname" name="user_firstname" value="<?= get_user_meta($user->ID)['first_name'][0] ?>" placeholder=" " aria-required="true"
                       autocomplete="given-name">
                <label for="user-firstname" class="field-label"><?= __('First name', 'mitfilmex') ?><sup>*</sup></label> <!--Fornavn-->
            </span>
            <span class="form-field-info">
                <span class="form-field-feedback"></span>
            </span>
        </span>
        <span class="form-field text-field">
            <span class="form-field-inner">
                <input type="text" class="text-field-input" id="user-lastname" name="user_lastname" value="<?= get_user_meta($user->ID)['last_name'][0] ?>" placeholder=" " aria-required="true"
                       autocomplete="family-name">
                <label for="user-lastname" class="field-label"><?= __('Surname', 'mitfilmex') ?><sup>*</sup></label> <!--Efternavn-->
            </span>
            <span class="form-field-info">
                <span class="form-field-feedback"></span>
            </span>
        </span>
    </div>
    <div class="form-field-wrapper two-col">
        <span class="form-field text-field">
            <span class="form-field-inner">
                <input type="email" class="text-field-input" id="user-email" name="user_email" value="<?= $user->user_email ?>" placeholder=" " aria-required="true">
                <label for="user-email" class="field-label"><?= __('E-mail', 'mitfilmex') ?><sup>*</sup></label> <!--E-mail-->
            </span>
            <span class="form-field-info">
                <span class="form-field-feedback"></span>
            </span>
        </span>
        <span class="form-field text-field">
            <span class="form-field-inner">
                <input type="email" class="text-field-input" id="confirm-email" name="confirm_email" value="" placeholder=" " aria-required="true">
                <label for="confirm-email" class="field-label"><?= __('Confirm e-mail', 'mitfilmex') ?><sup>*</sup></label> <!--Bekræft e-mail-->
            </span>
            <span class="form-field-info">
                <span class="form-field-feedback"></span>
            </span>
        </span>
    </div>
    <div class="form-field-wrapper two-col">
        <div class="form-field select-field">
            <span class="form-field-inner">
                <!-- Visible disabled select field -->
<select id="user-association" class="select-field-input" disabled>
    <option value="Ikke medlem" <?= (get_user_meta($user->ID)['association'][0] == 'Ikke medlem') ? 'selected' : '' ?>><?= __('No association', 'mitfilmex') ?></option>
    <?php if ($is_user_profile) : ?>
        <option value="DSF" <?= (get_user_meta($user->ID)['association'][0] === 'DSF') ? 'selected' : '' ?>>DSF</option>
    <?php endif; ?>
    <option value="DMF" <?= (get_user_meta($user->ID)['association'][0] === 'DMF') ? 'selected' : '' ?>>DMF</option>
    <option value="DAF" <?= (get_user_meta($user->ID)['association'][0] === 'DAF') ? 'selected' : '' ?>>DAF</option>
</select>

                <!-- Hidden input to include the value in the form submission -->
<input type="hidden" name="user_association" value="<?= get_user_meta($user->ID)['association'][0] ?>">

                <label for="user-association" class="field-top-label"><?= __('Association', 'mitfilmex') ?><sup>*</sup></label> <!--Tilhørsforhold-->
            </span>
            <span class="form-field-info full-width" <?= $is_user_profile ? 'style="display:none"' : '' ?>>
                 <p class="form-field-info-text"><?= __('I hereby give my consent, that Filmex may retrieve information about my membership, at the selected organization ', 'mitfilmex') ?></p>
                <!--Jeg giver samtykke til, at Filmex må indhente oplysninger, om mit medlemskab, hos den valgte organisation.-->
                <span class="form-field-feedback"></span>
            </span>
        </div>
        <div class="form-field checkbox-field dsf-consent" <?= $is_user_profile ? 'style="opacity:0"' : '' ?>>
            <label class="checkbox-field-label">


                <input id="dsf-consent" class="checkbox-field-input" type="checkbox"
                       name="dsf_consent"
                       value="1"
                    <?= $is_user_profile ? '' : 'style="opacity: 0; pointer-events: none;" disabled' ?>
                    <?= $dsf_consent_value == '1' ? 'checked="checked"' : '' ?>>

                <?php if (!$is_user_profile): ?>
                    <input type="hidden" name="dsf_consent" value="<?= $dsf_consent_value ?>">
                <?php endif; ?>

                <span class="checkmark"></span><span class="checkbox-label"><?= __('Statement of truth', 'mitfilmex') ?><sup>*</sup></span><!--Tro & Love-->
            </label>
            <span class="form-field-info full-width">
                <p class="form-field-info-text"><?= __('I hereby certify that the above information is true and correct.', 'mitfilmex') ?></p>
                <!--Jeg erklærer på tro og love at de afgivne oplysninger er korrekte.-->
                <span class="form-field-feedback"></span>
            </span>
        </div>
    </div>


    <input type="hidden" name="cpr_nr" value="<?= $user->user_login ?>">
    <input type="hidden" name="current_url" value="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>">
    <input type="hidden" name="action" value="update_user_data">
    <button type="button" id="update-user-form-submit" class="button" ><?= $is_user_profile ? 'Opdater' : __('Continue to your page', 'mitfilmex') ?></button><!--Videre til din side-->
</form>
<script type="text/javascript">
    (function ($) {


        jQuery(document).ready(function ($) {


            /***************************************
             * FORM VALIDATIOM
             ****************************************/
            function validateField($field) {
                let value = $field.val().trim();
                const fieldName = $field.attr('id');
                const $feedbackContainer = $field.closest('.form-field').find('.form-field-feedback');
                const $infoContainer = $field.closest('.form-field').find('.form-field-info');

                function showErrorMessage(message) {
                    $field.closest('.form-field').addClass('error');
                    $feedbackContainer.text(message).css('display', 'block');
                    return false;
                }

                function hideErrorMessage() {
                    $field.closest('.form-field').removeClass('error');
                    $feedbackContainer.text('').css('display', 'none');
                    return true;
                }

                if (fieldName === 'user-email') {
                    if (value === '') {
                        return showErrorMessage('<?= __('This field is mandatory', 'mitfilmex') ?>'); <!--Dette felt er påkrævet.-->
                    } else if (!isValidEmail(value)) {
                        return showErrorMessage('<?= __('Input a valid e-mail address.', 'mitfilmex') ?>');<!--Venligst indtast en gyldig e-mail-adresse. -->
                    }
                    return hideErrorMessage();
                } else if (fieldName === 'confirm-email') {
                    if (value === '') {
                        return showErrorMessage('<?= __('This field is mandatory', 'mitfilmex') ?>'); <!-- Dette felt er påkrævet.-->
                    } else {
                        let userEmail = $('#user-email').val().trim();
                        if (value !== userEmail) {
                            return showErrorMessage('<?= __('Confirmation e-mail must match the entered e-mail.', 'mitfilmex') ?>'); <!--Bekræftelses-e-mail skal matche e-mail.-->
                        }
                    }
                    return hideErrorMessage();
                } else if (fieldName === 'dsf-consent') {
                    if (!$field.prop('checked')) {
                        return showErrorMessage('<?= __('You need to confirm your entered information', 'mitfilmex') ?>'); <!--Du skal erklære på tro og love at de afgivne oplysninger er korrekte.-->
                    }
                    return hideErrorMessage();
                } else {
                    if (value === '') {
                        return showErrorMessage('<?= __('This field is mandatory', 'mitfilmex') ?>'); <!--Dette felt er påkrævet.-->
                    }
                    return hideErrorMessage();
                }
            }

            $(document).ready(function () {
                const textFields = $('.text-field-input:not(:disabled)');
                const selectFields = $('select:not(:disabled)');
                const checkboxFields = $('.checkbox-field-input:not(:disabled)');

                textFields.on('input', function () {
                    validateField($(this));
                });

                selectFields.change(function () {
                    validateField($(this));
                });

                checkboxFields.on('click', function () {
                    validateField($(this));
                });
            });

            function isValidEmail(email) {
                // Use a regular expression to validate email format
                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            const textFields = $('.text-field-input:not(:disabled)');
            const selectFields = $('.select-field-input:not(:disabled)');
            const checkboxFields = $('.checkbox-field-input:not(:disabled)');

            // Real-time validation on field change
            textFields.on('input', function () {
                validateField($(this));
            });
            selectFields.change(function () {
                validateField($(this));
            });
            checkboxFields.on('click', function () {
                validateField($(this));
            });

            /***************************************
             * FORM SUBMISSION
             ****************************************/

            $('#update-user-form-submit').on('click', function (event) {
                event.preventDefault();

                // Validate all fields
                let isValid = true;
                $('.text-field-input, select').each(function () {
                    isValid = validateField($(this)) && isValid;
                });
                if (isValid) {
                    let confirmationContent = '<div class="confirmation-modal-text"><?= __('Confirm changes?', 'mitfilmex') ?></div>'; <!--Bekræft ændring af oplysninger?-->
                    confirmationContent += '<button class="confirmation-modal-button" id="confirmation-button"><?= __('Confirm', 'mitfilmex') ?></button>'; <!--Bekræft-->
                    confirmationContent = '<div class="confirmation-modal-content">' + confirmationContent + '</div>';
                    let modal = lity(confirmationContent);

                    $(document).on('click', '#confirmation-button', function (e) {
                        e.preventDefault();

                        modal.close();
                        const $form = $('#update-user-form');
                        $.ajax({
                            url: $form.attr('action'),
                            method: 'POST',
                            data: $form.serialize(),
                            success: function(response) {

                                if (response.status === 'error') {
                                    $('#confirm-email').val('');
                                    const $emailFeedback = $('#user-email').closest('.form-field').find('.form-field-feedback');
                                    console.log('$emailFeedback', $emailFeedback, response.message, response);
                                    $emailFeedback.text(response.message).css('display', 'block');

                                    $('#user-email').focus();
                                } else {
                                    const $successFeedback = $('#user-email')
                                        .closest('.form-field')
                                        .find('.form-field-feedback');

                                    console.log('Success feedback:', response.message, response);
                                    $successFeedback
                                        .text(response.message || 'Dine oplysninger blev ændret korrekt!')
                                        .css({'display': 'block', 'color': 'green'}); // or however you want to style it

                                }
                            }
                        });
                    });
                }
            });
        });
    })(jQuery);
</script>