<?php include("include/head.php");?>
<body>
<!-- Example Modal Structure -->
<div id="modal-product-details" class="modal">
    <div class="modal-content">
        <h4>Product Details</h4>
        <textarea id="product_details"></textarea> <!-- CKEditor will initialize on this textarea -->
    </div>
    <div class="modal-footer">
        <button class="modal-close btn">Close</button>
    </div>
</div>

<div id="modal-product-description" class="modal">
    <div class="modal-content">
        <h4>Product Description</h4>
        <textarea id="product_description"></textarea> <!-- CKEditor will initialize on this textarea -->
    </div>
    <div class="modal-footer">
        <button class="modal-close btn">Close</button>
    </div>
</div>

<div id="modal-edit-productDetails" class="modal">
    <div class="modal-content">
        <h4>Edit Product Details</h4>
        <textarea id="edit_productDetails"></textarea> <!-- CKEditor will initialize on this textarea -->
    </div>
    <div class="modal-footer">
        <button class="modal-close btn">Close</button>
    </div>
</div>

<div id="modal-edit-productDescription" class="modal">
    <div class="modal-content">
        <h4>Edit Product Description</h4>
        <textarea id="edit_productDescription"></textarea> <!-- CKEditor will initialize on this textarea -->
    </div>
    <div class="modal-footer">
        <button class="modal-close btn">Close</button>
    </div>
</div>

<!-- Button to trigger modals -->
<button class="btn" id="open-modal-product-details">Open Product Details Modal</button>
<button class="btn" id="open-modal-product-description">Open Product Description Modal</button>
<button class="btn" id="open-modal-edit-productDetails">Open Edit Product Details Modal</button>
<button class="btn" id="open-modal-edit-productDescription">Open Edit Product Description Modal</button>
<script src="assets/js/bootstrap.bundle.min.js"></script>

    <!--plugins-->
    <script src="assets/js/jquery.min.js"></script>
    <!--plugins-->
    <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="assets/plugins/metismenu/metisMenu.min.js"></script>
    <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="plugins/sweetalert/sweetalert.min.js"></script>
    <script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/super-build/ckeditor.js"></script>
<script type="text/javascript">
	function initializeCKEditorForModal(modalId) {
    // Select all the textareas inside the modal
    const editors = document.querySelectorAll(`#${modalId} textarea`);

    editors.forEach((element) => {
        CKEDITOR.ClassicEditor
            .create(element, {
                toolbar: {
                    items: [
                        'exportPDF', 'exportWord', '|',
                        'findAndReplace', 'selectAll', '|',
                        'heading', '|',
                        'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'outdent', 'indent', '|',
                        'undo', 'redo', '-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'alignment', '|',
                        'link', 'uploadImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                        'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                        'textPartLanguage', '|',
                        'sourceEditing'
                    ],
                    shouldNotGroupWhenFull: true
                },
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                placeholder: 'Type your content here',
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                fontSize: {
                    options: [10, 12, 14, 'default', 18, 20, 22],
                    supportAllValues: true
                },
                htmlSupport: {
                    allow: [
                        {
                            name: /.*/,
                            attributes: true,
                            classes: true,
                            styles: true
                        }
                    ]
                },
                htmlEmbed: {
                    showPreviews: true
                },
                link: {
                    decorators: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://',
                        toggleDownloadable: {
                            mode: 'manual',
                            label: 'Downloadable',
                            attributes: {
                                download: 'file'
                            }
                        }
                    }
                },
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@apple', '@bears', '@brownie', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                '@sugar', '@sweet', '@topping', '@wafer'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
                removePlugins: [
                    'AIAssistant',
                    'CKBox',
                    'CKFinder',
                    'EasyImage',
                    'RealTimeCollaborativeComments',
                    'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeRevisionHistory',
                    'PresenceList',
                    'Comments',
                    'TrackChanges',
                    'TrackChangesData',
                    'RevisionHistory',
                    'Pagination',
                    'WProofreader',
                    'MathType',
                    'SlashCommand',
                    'Template',
                    'DocumentOutline',
                    'FormatPainter',
                    'TableOfContents',
                    'PasteFromOfficeEnhanced',
                    'CaseChange'
                ]
            })
            .then(editor => {
                // Optionally store the editor instance in a global variable if needed
                if(modalId === 'modal-product-details') window.globalEditorProductDetails = editor;
                if(modalId === 'modal-product-description') window.globalEditorProductDescription = editor;
                if(modalId === 'modal-edit-productDetails') window.globalEditorEditProductDetails = editor;
                if(modalId === 'modal-edit-productDescription') window.globalEditorEditProductDescription = editor;
            })
            .catch(error => {
                console.error(error);
            });
    });
}

// Function to open a modal and initialize CKEditor when the modal is shown
function openModalAndInitializeEditor(modalId) {
    const modal = document.getElementById(modalId);
    
    // Open the modal (using Materialize or Bootstrap modal show for example)
    const instance = M.Modal.getInstance(modal);
    instance.open();

    // Initialize CKEditor inside the modal after it opens
    initializeCKEditorForModal(modalId);
}

// Open modals with CKEditor initialization
document.getElementById('open-modal-product-details').addEventListener('click', () => openModalAndInitializeEditor('modal-product-details'));
document.getElementById('open-modal-product-description').addEventListener('click', () => openModalAndInitializeEditor('modal-product-description'));
document.getElementById('open-modal-edit-productDetails').addEventListener('click', () => openModalAndInitializeEditor('modal-edit-productDetails'));
document.getElementById('open-modal-edit-productDescription').addEventListener('click', () => openModalAndInitializeEditor('modal-edit-productDescription'));

</script>
</body>
</html>