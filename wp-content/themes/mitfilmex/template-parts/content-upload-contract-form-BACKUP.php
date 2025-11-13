<?php
global $user;
$user_meta = $meta = get_user_meta($user->ID);
$association = get_user_meta( $user->ID, 'association', true );
$consent = get_user_meta( $user->ID, 'dsf_consent', true );
?>

<div id="upload-contract-form-pop-up" class="lity-hide">
    <div>
    <h2><?= __('Upload contract', 'mitfilmex') ?></h2>
    <form id="upload-contract-form" enctype="multipart/form-data" method="POST" action="<?php echo admin_url('admin-ajax.php') ?>">
        <div class="form-field-wrapper two-col">
            <span class="form-field text-field req">
                <span class="form-field-inner">
                    <input type="text" class="text-field-input" id="production-title" name="production_title" value="" placeholder=" " aria-required="true" required>
                    <label for="production-title" class="field-label"><?= __('Production title', 'mitfilmex') ?><sup>*</sup></label> <!--Produktionstitel-->
                </span>
                <div class="form-field-info">
                <p class="form-field-info-text"><?= __('Specify the title of the production to which this royalty pertains.', 'mitfilmex') ?></p><!--Angiv titlen på produktionen som denne rettighed omhandler.-->
                <div class="form-field-feedback"></div>
                </div>
            </span>
            <span class="form-field text-field req">
                <span class="form-field-inner">
                    <input type="text" class="text-field-input" id="royalty-signing-date" name="royalty_signing_date" value="" placeholder=" " aria-required="true" required>
                    <label for="royalty-signing-date" class="field-label"><?= __('Signature date', 'mitfilmex') ?><sup>*</sup></label><!--Underskriftsdato-->
                </span>
                <div class="form-field-info">
                    <p class="form-field-info-text"><?= __('Contract signature date', 'mitfilmex') ?></p><!--Dato for kontraktens underskrivelse.-->
                    <div class="form-field-feedback"></div>
                </div>
            </span>
        </div>
        <div class="form-field-wrapper two-col">

            <div class="form-field select-field req">
                <span class="form-field-inner">
                    <select name="royalty_type" id="royalty-type" class="select-field-input" aria-required="true" onclick="this.setAttribute('value', this.value);" value="" required>
                        <option value="" selected="selected" class="gf_placeholder"></option>
                        <option value="Andet"><?= __('Other', 'mitfilmex') ?></option><!--Andet-->
                        <option value="Drama"><?= __('Drama', 'mitfilmex') ?></option><!--Drama-->
                        <option value="Dubbing"><?= __('Dubbing', 'mitfilmex') ?></option><!--Dubbing-->
                        <option value="Indtaling"><?= __('Voice recording', 'mitfilmex') ?></option><!--Indtaling-->
                        <option value="Radiodrama"><?= __('Radio drama', 'mitfilmex') ?></option><!--Radiodrama-->
                        <option value="Radioreklame"><?= __('Radio commercial', 'mitfilmex') ?></option><!--Radioreklame-->
                        <option value="Reklamefilm billede"><?= __('Commercial photo', 'mitfilmex') ?></option><!--Reklamefilm billede-->
                        <option value="Reklamefilm lyd"><?= __('Sound commercial', 'mitfilmex') ?></option><!--Reklamefilm lyd-->
                        <option value="Spillefilm"><?= __('Feature film', 'mitfilmex') ?></option><!--Spillefilm-->
                        <option value="TV-Serie"><?= __('TV series', 'mitfilmex') ?></option><!--TV-Serie-->
                        <option value="Ukendt"><?= __('Unknown', 'mitfilmex') ?></option><!--Ukendt-->
                        <option value="Underholdning"><?= __('Entertainment', 'mitfilmex') ?></option><!--Underholdning-->
                    </select>
                    <label for="royalty-type" class="field-top-label"><?= __('Royalty type', 'mitfilmex') ?><sup>*</sup></label><!--Rettighedstype-->
                </span>
                <div class="form-field-info">
                    <p class="form-field-info-text"><?= __('Choose royalty type', 'mitfilmex') ?></p><!--Vælg rettighedstype.-->
                    <div class="form-field-feedback"></div>
                </div>
            </div>
            <?php  if (current_user_can('activate_plugins')) : ?>
                <span class="form-field text-field">
                    <span class="form-field-inner">
                        <input type="number" class="text-field-input" id="number-of-spots" name="number_of_spots" value="" placeholder=" " aria-required="false">
                        <label for="number-of-spots" class="field-label"><?= __('Spot quantity', 'mitfilmex') ?></label><!--Antal spots-->
                    </span>
                    <div class="form-field-info full-width">
                        <p class="form-field-info-text"><?= __('The contract includes this number of spots.', 'mitfilmex') ?></p><!--Kontrakten omfatter dette antal spots.-->
                        <div class="form-field-feedback"></div>
                    </div>
                </span>
            <?php endif; ?>
        </div>

        <div class="form-field-wrapper">
            <div class="form-field textarea-field">
                <span class="form-field-inner">
                    <textarea name="royalty_owner_comment" id="royalty-owner-comment" placeholder=" " class="textarea large" aria-invalid="false" rows="10" cols="50"></textarea>
                    <label for="royalty-owner-comment" class="field-top-label"><?= __('Comment', 'mitfilmex') ?></label><!--Kommentar-->
                </span>
                <div class="form-field-info">
                    <p class="form-field-info-text"><?= __('Comments for Filmex that may be relevant for the case processing', 'mitfilmex') ?></p><!--Kommentarer til Filmex der kan være relevant for sagsbehandlingen.-->
                    <div class="form-field-feedback"></div>
                </div>
            </div>
        </div>
        <div class="form-field-wrapper">
            <div class="form-field upload-field">
                <span class="form-field-inner">
                    <input type="file" name="files[]" id="multi-upload-input" multiple required accept=".pdf, .png, .jpg">
                    <label for="multi-upload-input" class="button select-files-button-label"><?= __('Choose files', 'mitfilmex') ?></label><!--Vælg filer-->
                </span>
                <button type="button" id="file-upload-button">Upload</button>
                <?php wp_nonce_field('upload_contract_files', 'upload_nonce'); ?>
                <div class="form-field-info">
                    <p class="form-field-info-text"><?= __('Accepted file types', 'mitfilmex') ?>: pdf, png, jpg, <?= __('Max. file size', 'mitfilmex') ?>: 5 MB, <?= __('Max. files', 'mitfilmex') ?>: 10.</p><!--Max. filer-->
                    <div id="upload-progress"></div>
                </div>
            </div>
        </div>

        <input type="hidden" name="contract_id" value="<?= uniqid() ?>">
        <input type="hidden" name="royalty_owner" value="<?= $user->display_name ?>">
        <input type="hidden" name="cpr_nr" value="<?= $user->user_login ?>">
        <input type="hidden" name="user_email" value="<?= $user->user_email ?>">
        <input type="hidden" name="association" value="<?= $association?>">
        <input type="hidden" name="consent" value="<?= (int)$consent ?>">

        <input type="hidden" name="action" value="contract_form_submit">

        <div class="submit-button-wrapper">
            <input type="submit" id="upload-contract-form-submit" class="button" value="<?= __('Send contract to Filmex', 'mitfilmex') ?>" disabled><!--Send kontrakt til Filmex-->
            <div class="spinner"></div>
        </div>


        <?php wp_nonce_field('contract_form_submit_nonce', 'contract_form_submit_nonce'); ?>
    </form>

    <script>
        (function ($) {

            /*******************************************************************
             *   Document Ready
             *****************************************************************/
            $(document).ready(function () {

                /***************************************
                 * FORM VALIDATIOM
                 ****************************************/
                const dateRegex = /^(0?[1-9]|[12][0-9]|3[01])-(0?[1-9]|1[012])-\d{4}$/


                // Function to validate a specific field
                function validateUploadContractField($field) {
                    let value = $field.val().trim();
                    const fieldName = $field.attr('id');
                    const $feedbackContainer = $field.closest('.form-field').find('.form-field-feedback');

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

                    if (fieldName === 'production-title') {
                        if (value === '') {
                            return showErrorMessage('<?= __('This field is mandatory.', 'mitfilmex') ?>');<!--Dette felt er påkrævet.-->
                        }
                        return hideErrorMessage();
                    } else if (fieldName === 'royalty-signing-date') {
                        if (value === '') {
                            return showErrorMessage('<?= __('This field is mandatory.', 'mitfilmex') ?>');<!--Dette felt er påkrævet.-->
                        } else if (!dateRegex.test(value)) {
                            return showErrorMessage('<?= __('Please input a valid date with in this format: dd-mm-yyyy.', 'mitfilmex') ?>');<!--Venligst indtast en gyldig dato i formatet dd-mm-yyyy.-->
                        }
                        return hideErrorMessage();
                    } else if (fieldName === 'royalty-type') {
                        if (value === '') {
                            return showErrorMessage('<?= __('Please select a royalty type.', 'mitfilmex') ?>');<!--Venligst vælg en rettighedstype.-->
                        }
                        return hideErrorMessage();
                    } else {
                        // No validation for other fields
                        return true;
                    }
                }

                // Function to validate all fields
                const textFields = $('.text-field-input:not(:disabled)');
                const selectFields = $('.select-field-input:not(:disabled)');

                // Real-time validation on field change
                textFields.on('input', function () {
                    validateUploadContractField($(this));
                });
                selectFields.change(function () {
                    validateUploadContractField($(this));
                });

                /***************************************
                 * FILE UPLOAD HANDLING
                 ****************************************/

                let fileUploadSuccess = false;
                const fileUploadBtn = $('#file-upload-button');
                const uploadProgress = $('#upload-progress');

                fileUploadBtn.on('click', function () {
                    const form = $('#upload-contract-form')[0];
                    let formData = new FormData(form);
                    const formUploadNonce = $('#upload-contract-form').find('[name="upload_nonce"]').val();

                    formData.append('action', 'upload_contract_files');
                    formData.append('nonce', formUploadNonce);

                    // Check if at least one image is selected
                    let files = $('#multi-upload-input')[0].files;
                    if (files.length === 0) {
                        uploadProgress.text('<?= __('Please select at least one image', 'mitfilmex') ?>');<!--Venligst vælg mindst ét billede.-->
                        return;
                    } else {
                        $('#upload-contract-form-submit').prop('disabled', false);
                    }

                    var xhr = new XMLHttpRequest();

                    // Track the upload progress
                    xhr.upload.addEventListener('progress', function (event) {
                        if (event.lengthComputable) {
                            var progress = Math.round((event.loaded / event.total) * 100);
                            uploadProgress.text('<?= __('Uploading', 'mitfilmex') ?> : ' + progress + '%');<!--Uploader:-->
                        }
                    });

                    // Handle the response when the upload is complete
                    xhr.addEventListener('load', function () {
                        if (xhr.status === 200) {
                            // Handle the success response
                            uploadProgress.text('<?= __('Upload completed', 'mitfilmex') ?>!');<!--Upload gennemført-->
                            console.log(xhr.responseText);ac
                            fileUploadSuccess = true;
                            $('#upload-contract-form-submit').prop('disabled', false);
                        } else {
                            uploadProgress.text('<?= __('Upload error', 'mitfilmex') ?>!');<!--Upload fejl-->
                            console.log('Error:', xhr.status);
                        }
                    });

                    // Handle any network errors
                    xhr.addEventListener('error', function () {
                        uploadProgress.text('<?= __('Network error', 'mitfilmex') ?>!');<!--Netværksfejl-->
                        console.log('Network Error');
                    });

                    // Open and send the AJAX request to admin-ajax.php
                    xhr.open('POST', '<?php echo esc_url(admin_url('admin-ajax.php')); ?>', true);
                    xhr.setRequestHeader('X-WP-Nonce', '<?php echo wp_create_nonce("upload_contract_files"); ?>');
                    xhr.send(formData);
                });


                $('#multi-upload-input').on('change', showFileName);

                function showFileName(event) {

                    // the change event gives us the input it occurred in
                    const input = event.target;

                    let fileName = input.files[0].name;
                    const fileCount = input.files.length;

                    if (fileCount === 1) {
                        uploadProgress.text('<?= __('File name', 'mitfilmex') ?>: ' + fileName);<!--Filnavn-->
                    } else {
                        uploadProgress.text(fileCount + ' <?= __('Files', 'mitfilmex') ?>');<!--Filer-->
                    }
                }

                /***************************************
                 * FORM SUBMISSION
                 ****************************************/

                $('#upload-contract-form-submit').on('click', function (event) {
                    event.preventDefault();
                    if (!fileUploadSuccess) {
                        console.log('Filer endnu ikke uploadet!');
                    } else {

                        const $submitButton = $(this);
                        const $spinner = $('.spinner');

                        // Construct the confirmation modal content
                        let confirmationContent = '<div class="confirmation-modal-text"><?= __('Confirm changes?', 'mitfilmex') ?></div>'; // Confirm changes?
                        confirmationContent += '<button class="confirmation-modal-button" id="confirmation-button"><?= __('Confirm', 'mitfilmex') ?></button>'; // Confirm
                        confirmationContent = '<div class="confirmation-modal-content">' + confirmationContent + '</div>';
                        let modal = lity(confirmationContent);


                        $(document).on('click', '#confirmation-button', function () {
                            modal.close();

                            $submitButton.addClass('disabled').attr('disabled', true);
                            $spinner.show();

                            let isValid = true;
                            $('.text-field-input, .select-field-input').each(function () {
                                isValid = validateUploadContractField($(this)) && isValid;
                            });


                                $spinner.hide();
                                $('#upload-contract-form').submit();
                                $submitButton.removeClass('disabled').removeAttr('disabled');



/*                            if (isValid) {
                                $submitButton.addClass('disabled').attr('disabled', true);
                                $spinner.show();
                                $spinner.blur();
                                $('body').focus();


                                $spinner.hide();

                                $submitButton.removeClass('disabled').removeAttr('disabled');

                            }*/
                        });




                    }
                });

            });


        })(jQuery);
    </script>
    </div>
</div>