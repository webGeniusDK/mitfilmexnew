<?php
global $user;
$user_meta = $meta = get_user_meta($user->ID);
$association = get_user_meta($user->ID, 'association', true);
$consent = get_user_meta($user->ID, 'dsf_consent', true);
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
                <p class="form-field-info-text"><?= __('Specify the title of the production to which this royalty pertains.', 'mitfilmex') ?></p>
                    <!--Angiv titlen på produktionen som denne rettighed omhandler.-->
                <div class="form-field-feedback"></div>
                </div>
            </span>
                <span class="form-field text-field req">
                <span class="form-field-inner">
                    <input type="text" class="text-field-input" id="royalty-signing-date" name="royalty_signing_date" value="" autocomplete="off" placeholder=" " aria-required="true" required>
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
            </div>

            <div class="form-field-wrapper">
                <div class="form-field textarea-field">
                <span class="form-field-inner">
                    <textarea name="royalty_owner_comment" id="royalty-owner-comment" placeholder=" " class="textarea large" aria-invalid="false" rows="10" cols="50"></textarea>
                    <label for="royalty-owner-comment" class="field-top-label"><?= __('Comment', 'mitfilmex') ?></label><!--Kommentar-->
                </span>
                    <div class="form-field-info">
                        <p class="form-field-info-text"><?= __('Comments for Filmex that may be relevant for the case processing', 'mitfilmex') ?></p>
                        <!--Kommentarer til Filmex der kan være relevant for sagsbehandlingen.-->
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
                        <p class="form-field-info-text"><span><?= __('Accepted file types', 'mitfilmex') ?>: pdf, png, jpg</span>, <span><?= __('Max. file size', 'mitfilmex') ?>: 5
                            MB</span>, <span><?= __('Max. files', 'mitfilmex') ?>: 10</span>.</p><!--Max. filer-->
                        <div id="upload-progress"></div>
                    </div>
                    <div class="upload-file-list" style="display: none"></div>
                </div>
            </div>

            <input type="hidden" name="contract_id" value="<?= uniqid() ?>">
            <input type="hidden" name="royalty_owner" value="<?= $user->display_name ?>">
            <input type="hidden" name="cpr_nr" value="<?= $user->user_login ?>">
            <input type="hidden" name="user_email" value="<?= $user->user_email ?>">
            <input type="hidden" name="association" value="<?= $association ?>">
            <input type="hidden" name="consent" value="<?= (int)$consent ?>">

            <input type="hidden" name="action" value="contract_form_submit">
            <?php wp_nonce_field('contract_form_submit_nonce', 'contract_form_submit_nonce'); ?>

            <div class="submit-button-wrapper field-disabled">
                <input type="submit" id="upload-contract-form-submit" class="button" value="<?= __('Send contract to Filmex', 'mitfilmex') ?>" disabled><!--Send kontrakt til Filmex-->
                <div id="spinner"></div>
            </div>


        </form>

        <script>
            (function ($) {

                const formHandler = {
                    init: function () {
                        this.bindEvents();
                        this.selectedFiles = [];
                        this.fileUploadSuccess = false;
                        this.allFilesUploaded = false;
                        this.checkFormSubmissionSuccess();
                        this.updateUI();
                    },
                    bindEvents: function () {
                        const self = this; // Define self to refer to formHandler

                        $('.text-field-input[required]').on('blur input', function () {
                            $(this).data('interacted', true);
                            self.validateField($(this));
                            self.updateUI();
                        });
                        $('select[required]').on('blur change', function () {
                            $(this).data('interacted', true);
                            self.validateSelectField($(this));
                            self.updateUI();
                        });
                        // Bind change events for file input
                        $('#multi-upload-input').on('change', (event) => {
                            self.handleFileSelection(event);
                        });
                        // Bind click event for submit button
                        $('#upload-contract-form-submit').on('click', (event) => {
                            event.preventDefault(); // Prevent the default form submission
                            self.submitForm(event)
                        });
                        $('#royalty-signing-date').datepicker({
                            dateFormat: 'dd-mm-yy',
                            onClose: function () {
                                $(this).data('interacted', true); // Mark as interacted when datepicker closes
                                self.validateField($(this)); // Validate the field
                                self.updateUI(); // Optionally, update the UI if your validation affects it
                            }
                        });
                        $('#file-upload-button').on('click', () => {
                            self.uploadFiles();
                        });

                    },
                    sanitizeFileName: function (filename) {
                        // Extract file extension
                        let extension = filename.substring(filename.lastIndexOf('.'));
                        let nameWithoutExtension = filename.substring(0, filename.lastIndexOf('.'));

                        // Calculate max length for name part (excluding extension)
                        let maxLength = 30 - extension.length;

                        // Shorten and sanitize the name part of the filename
                        let sanitized = nameWithoutExtension.length > maxLength ? nameWithoutExtension.substring(0, maxLength) : nameWithoutExtension;
                        sanitized = sanitized.replace(/\s+/g, '_');
                        sanitized = sanitized.replace(/['"]+/g, '');
                        sanitized = sanitized.replace(/[^a-zA-Z0-9-_]/g, ''); // Note: Removed \. from regex to not remove dots in extension

                        // Concatenate the sanitized name with the original extension
                        return sanitized + extension;
                    },
                    checkFormSubmissionSuccess: function () {
                        // Check if a successful form submission flag is stored in session storage
                        if (sessionStorage.getItem('formSubmissionSuccess')) {
                            // Example action - Display a success message to the user
                            alert("<?= __('Form submitted successfully.', 'mitfilmex') ?>"); // Replace this with your actual method to display messages

                            // Remove the flag from session storage to prevent repetitive actions
                            sessionStorage.removeItem('formSubmissionSuccess');
                        }
                    },
                    checkFormValidity: function () {
                        let isFormFieldsValid = true;
                        let isAtLeastOneFileUploaded = false;
                        let areAllSelectedFilesUploaded = true;

                        // Validate all required text and select fields
                        $('.text-field-input[required], .select-field-input[required]').each((index, element) => {
                            if (!this.validateField($(element))) {
                                isFormFieldsValid = false;
                            }
                        });
                        $('select[required]').each((index, element) => {
                            if (!this.validateSelectField($(element))) {
                                isFormFieldsValid = false;
                            }
                        });

                        // Since at least one file upload is mandatory, adjust the checks accordingly
                        if (this.selectedFiles.length > 0) {
                            isAtLeastOneFileUploaded = this.selectedFiles.some(file => file.uploaded);
                            areAllSelectedFilesUploaded = this.selectedFiles.every(file => file.uploaded);
                        } else {
                            // If no files are selected, then both checks fail as uploading at least one file is mandatory
                            isAtLeastOneFileUploaded = false;
                            areAllSelectedFilesUploaded = false;
                        }

                        return isFormFieldsValid && isAtLeastOneFileUploaded && areAllSelectedFilesUploaded;
                    },
                    validateField: function ($field) {
                        const dateRegex = /^(0?[1-9]|[12][0-9]|3[01])-(0?[1-9]|1[012])-\d{4}$/

                        let isValidField = true;
                        const fieldId = $field.attr('id');
                        const value = $field.val().trim();
                        const $feedback = $field.closest('.form-field').find('.form-field-feedback'); // Ensure we're targeting the correct feedback element
                        const hasInteracted = $field.data('interacted') || false;

                        // Validation logic based on field ID
                        if (hasInteracted) { // Show feedback only if the field was interacted with
                            if (fieldId === 'production-title' && !value) {
                                $feedback.text('<?= __('This field is mandatory.', 'mitfilmex') ?>').show();
                                isValidField = false;
                            } else if (fieldId === 'royalty-signing-date' && !dateRegex.test(value)) {
                                $feedback.text('<?= __('Please input a valid date in the format dd-mm-yy.', 'mitfilmex') ?>').show();
                                isValidField = false;
                            } else {
                                $feedback.hide(); // Hide feedback if valid
                            }

                            $field.closest('.form-field').toggleClass('error', !isValidField);
                        }

                        return isValidField;

                    },
                    validateSelectField: function ($select) {
                        let value = $select.val();
                        let isValidField = value !== "";
                        const hasInteracted = $select.data('interacted') || false;
                        const $feedback = $select.closest('.form-field').find('.form-field-feedback'); // Ensure we're targeting the correct feedback element

                        // Show feedback if the field was interacted with and is not valid
                        if (hasInteracted) {
                            if (!isValidField) {
                                $feedback.text('<?= __('Please select a value.', 'mitfilmex') ?>').show();
                                isValidField = false;
                            } else {
                                $feedback.hide();
                            }
                            $select.closest('.form-field').toggleClass('error', !isValidField);
                        }

                        return isValidField;
                    },
                    validateFiles: function (files) {
                        const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                        let isValid = true;
                        let errorMessage = '';

                        if (Array.from(files).some(file => !allowedTypes.includes(file.type))) {
                            errorMessage = '<?= __('One or more files are not of the allowed types. Only PDF, PNG, and JPG are allowed.', 'mitfilmex') ?>';
                            isValid = false;
                        } else if (Array.from(files).some(file => file.size > 5242880)) { // 5MB limit
                            errorMessage = '<?= __('File size must be less than 5MB.', 'mitfilmex') ?>';
                            isValid = false;
                        }

                        return {isValid, errorMessage};
                    },
                    uploadFiles: function () {
                        // Check if there are any files marked as not uploaded in selectedFiles
                        if (this.selectedFiles.length === 0 || !this.selectedFiles.some(fileObj => !fileObj.uploaded)) {
                            $('#upload-progress').text('<?= __('Please select at least one file', 'mitfilmex') ?>');
                            return;
                        }

                        let formData = new FormData();
                        formData.append('action', 'upload_contract_files');
                        formData.append('nonce', $('#upload-contract-form').find('[name="upload_nonce"]').val());

                        // Add only files that haven't been uploaded yet
                        this.selectedFiles.forEach(fileObj => {
                            if (!fileObj.uploaded) {
                                formData.append('files[]', fileObj.file);
                            }
                        });

                        const xhr = new XMLHttpRequest();
                        xhr.upload.addEventListener('progress', (event) => {
                            if (event.lengthComputable) {
                                let progress = Math.round((event.loaded / event.total) * 100);
                                $('#upload-progress').text(`<?= __('Uploading:', 'mitfilmex') ?> ${progress}%`);
                            }
                        });
                        xhr.addEventListener('load', () => {
                            if (xhr.status === 200) {
                                const response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    $('#upload-progress').text('<?= __('Upload completed!', 'mitfilmex') ?>');
                                    // Mark all files as uploaded based on the server response
                                    // This assumes the server returns a list of uploaded file names
                                    // Adjust this logic as needed based on your actual server response
                                    this.onUploadSuccess(response.data.uploaded_files);
                                } else {
                                    $('#upload-progress').text('<?= __('Upload error!', 'mitfilmex') ?>');
                                }
                            } else {
                                $('#upload-progress').text('<?= __('Upload error!', 'mitfilmex') ?>');
                            }
                        });
                        xhr.addEventListener('error', () => {
                            $('#upload-progress').text('<?= __('Network error!', 'mitfilmex') ?>');
                        });
                        xhr.open('POST', '<?php echo esc_url(admin_url('admin-ajax.php')); ?>', true);
                        xhr.setRequestHeader('X-WP-Nonce', '<?php echo wp_create_nonce("upload_contract_files"); ?>');
                        xhr.send(formData);
                    },
                    handleFileSelection: function (event) {
                        const input = event.target;
                        const files = input.files;
                        const validation = this.validateFiles(files); // Using the Version 1 of validateFiles

                        if (!validation.isValid) {
                            alert(validation.errorMessage);
                            $(input).val(''); // Reset the file input
                            return; // Stop further processing
                        }

                        // Prepare a temporary array to add new valid files
                        let newValidFiles = [];

                        Array.from(files).forEach(file => {
                            // Apply filename sanitization
                            let sanitizedFileName = this.sanitizeFileName(file.name);

                            // Check if this file is already in selectedFiles
                            if (!this.selectedFiles.some(fileObj => this.sanitizeFileName(fileObj.file.name) === sanitizedFileName && fileObj.file.size === file.size)) {
                                // Create a new File object with the sanitized name for display and further processing
                                let newFile = new File([file], sanitizedFileName, {type: file.type});
                                newValidFiles.push({file: newFile, uploaded: false});
                            }
                        });

                        // Check if adding new files exceeds the limit
                        if (this.selectedFiles.length + newValidFiles.length > 10) {
                            alert("<?= __('You can only upload a maximum of 10 files.', 'mitfilmex') ?>");
                            return;
                        }

                        // Add the new valid files to selectedFiles array since they don't exceed the limit
                        this.selectedFiles = this.selectedFiles.concat(newValidFiles);

                        this.updateFileDisplay();
                        this.updateUI();
                    },

                    submitForm: function (event) {
                        event.preventDefault();
                        const $spinner = $('#spinner');

                        let ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

                        let formData = new FormData(document.getElementById('upload-contract-form'));
                        formData.append('action', 'contract_form_submit'); // Match the action to your PHP handler

                        $(event.currentTarget).prop('disabled', true).addClass('disabled');
                        $spinner.show();

                        $.ajax({
                            url: ajaxUrl,
                            type: 'POST',
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function (response) {
                                $spinner.hide();
                                if (response.success) {
                                    const successMessage = response.data.message;
                                    $('#messageContainer').html(`<div id="successMessage" class="alert feedback-message">${successMessage}</div>`);
                                    sessionStorage.setItem('formSubmissionSuccess', 'true');
                                    location.reload();

                                } else {
                                    alert('<?= __('Submission failed:', 'mitfilmex') ?> ' + (response.data || '<?= __('Unknown error', 'mitfilmex') ?>'));
                                    $(event.currentTarget).prop('disabled', false).removeClass('disabled');
                                }
                            },
                            error: function (xhr, status, error) {
                                let response = JSON.parse(xhr.responseText);
                                alert('<?= __('Submission failed:', 'mitfilmex') ?> ' + (response.data || '<?= __('Unknown error', 'mitfilmex') ?>'));
                                $spinner.hide();
                                $(event.currentTarget).prop('disabled', false).removeClass('disabled');
                            }
                        });
                    },
                    updateFileUploadSuccess: function () {
                        this.fileUploadSuccess = this.selectedFiles.length > 0 && this.selectedFiles.every(file => file.uploaded);
                    },
                    getFileTypeThumbnail: function (file) {
                        const fileType = file.type;
                        let thumbnailSrc = '';

                        if (fileType.startsWith('image/jpeg')) {
                            thumbnailSrc = 'file-type-jpg.svg';
                        } else if (fileType === 'image/png') {
                            thumbnailSrc = 'file-type-png.svg';
                        } else if (fileType === 'application/pdf') {
                            thumbnailSrc = 'file-type-pdf.svg';
                        }

                        return thumbnailSrc;
                    },
                    removeFile: function (index) {
                        const fileObj = this.selectedFiles[index];
                        if (fileObj.uploaded && fileObj.serverFileName) {
                            const formData = new FormData();
                            formData.append('action', 'delete_uploaded_file');
                            formData.append('nonce', '<?php echo wp_create_nonce("delete_uploaded_file_nonce"); ?>');
                            formData.append('fileName', fileObj.serverFileName);

                            $.ajax({
                                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                                type: 'POST',
                                data: formData,
                                contentType: false,
                                processData: false,
                                success: (response) => {
                                    if (response.success) {
                                        $('#upload-progress').text('<?= __('File deleted', 'mitfilmex') ?>');
                                    } else {
                                        $('#upload-progress').text('<?= __('Failed to delete file', 'mitfilmex') ?>');
                                    }
                                },
                                error: (xhr, status, error) => {
                                    console.error('AJAX error:', status, error);
                                }
                            });
                        }

                        this.selectedFiles.splice(index, 1);
                        this.updateFileInputFiles();
                        this.updateFileDisplay();
                        this.updateUI();
                    },
                    onUploadSuccess: function (uploadedFileNames) {
                        // Assuming the server's response can be directly correlated with the original files
                        this.selectedFiles.forEach(fileObj => {
                            const baseName = fileObj.file.name.split('.')[0].toLowerCase();
                            const match = uploadedFileNames.find(uploadedFileName => uploadedFileName.includes(baseName));
                            if (match) {
                                fileObj.uploaded = true;
                                fileObj.serverFileName = match; // Store the matched server filename
                            }
                        });

                        // After updating the uploaded status, refresh the display of files
                        this.updateFileDisplay();

                        // Update the overall UI state, reflecting changes like enabling the submit button if all conditions are met
                        this.updateUI(); // Ensure this method properly handles enabling/disabling the submit button

                        // Remove any existing hidden inputs for uploaded files to prevent duplication
                        $('input[name="uploaded_files[]"]').remove();
                        // Create a new hidden input for each uploaded file name for server-side processing
                        uploadedFileNames.forEach(uploadedFileName => {
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'uploaded_files[]', // Name of the input used by the server to process uploaded files
                                value: uploadedFileName // The name of the file returned by the server
                            }).appendTo('#upload-contract-form'); // Adding the hidden inputs to the form
                        });
                    },
                    updateFileDisplay: function () {
                        const fileListContainer = $('.upload-file-list');
                        fileListContainer.empty();
                        const imgDir = '<?= get_template_directory_uri() ?>/img/';

                        this.selectedFiles.forEach((fileObj, index) => {
                            let fileItem = $('<li>');
                            const thumbnailSrc = this.getFileTypeThumbnail(fileObj.file);
                            let thumbnailImg = $('<img>').attr('src', imgDir + thumbnailSrc);
                            fileItem.append(thumbnailImg).append(` ${fileObj.file.name}`);

                            let deleteLink = $('<a href="#" class="file-delete"></a>').on('click', (e) => {
                                e.preventDefault();
                                this.removeFile(index);
                            }).append($('<img>').attr('src', imgDir + 'close.svg').attr('alt', 'Delete'));
                            fileItem.append(deleteLink);

                            if (fileObj.uploaded) {
                                fileItem.append('<span class="uploaded-flag">- <?= __('Uploaded', 'mitfilmex') ?></span>');
                            } else {
                                fileItem.append('<span class="uploaded-flag pending">- <?= __('Not Uploaded. Click Upload', 'mitfilmex') ?></span>');
                            }

                            fileListContainer.append(fileItem);
                        });

                        fileListContainer.toggle(this.selectedFiles.length > 0);
                    },
                    updateFileInputFiles: function () {
                        const dt = new DataTransfer();
                        this.selectedFiles.forEach(fileObj => dt.items.add(fileObj.file));
                        $('#multi-upload-input')[0].files = dt.files;
                    },
                    updateUI: function () {
                        // Check form fields validity and file upload status
                        let formIsValid = this.checkFormValidity();

                        // Enable submit button if form is valid; otherwise, disable
                        if (formIsValid) {
                            $('#upload-contract-form-submit').removeAttr('disabled').parent().removeClass('field-disabled');
                        } else {
                            $('#upload-contract-form-submit').attr('disabled', 'disabled').parent().addClass('field-disabled');
                        }
                    },
                };

                /*******************************************************************
                 *   Document Ready
                 *****************************************************************/
                $(document).ready(function () {
                    formHandler.init();
                });


            })(jQuery);
        </script>
    </div>
</div>