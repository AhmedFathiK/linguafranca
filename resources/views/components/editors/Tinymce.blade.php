@switch($mode)
    @case("basic")
        <script>
            tinymce.init({
                selector: 'textarea{{$selector}}',
                menubar: false,
                plugins: [
                    'advlist autolink lists link image charmap print preview anchor',
                    'searchreplace visualblocks code fullscreen',
                    'insertdatetime media table paste code help wordcount'
                ],
                toolbar: 'undo redo | formatselect | ' +
                    'bold italic backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'removeformat | help',
                content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
            });
        </script>
    @break
    @default
        <!-- The Modal to add audio -->
        <button id="add_audio" type="button" class="btn btn-primary" data-toggle="modal" data-target="#linkconverter"
            style="display: none;">
            Add Audio
        </button>
        <div class="modal fade " id="linkconverter">
            <div class="modal-dialog modal-dialog-centered ">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Cloud audio <span style="color: red">embededer</span></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="container">
                            <div class="row" id="main">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="google_link">Google drive shared file:</label>
                                        <input type="text" class="form-control" id="google_link" placeholder="Google link">
                                    </div>
                                    <div class="form-group">
                                        <label for="onedrive_link">OneDrive embed link:</label>
                                        <input type="text" class="form-control" id="onedrive_link"
                                            placeholder="OneDrive embed link">
                                    </div>
                                    <div class="form-group">
                                        <label for="dropbox_link">DropBox shared file:</label>
                                        <input type="text" class="form-control" id="dropbox_link" placeholder="DropBox link">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button onClick="convert()" type="button" class="btn btn-primary" data-dismiss="modal">Add</button>
                    </div>

                </div>
            </div>
        </div>
        <script>
            tinymce.init({
                selector: 'textarea{{$selector}}',
                plugins: 'print preview importcss searchreplace autolink autosave save directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons code',
                mobile: {
                    plugins: 'print preview importcss searchreplace autolink autosave save directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount textpattern noneditable help charmap quickbars emoticons'
                },
                menubar: 'file edit view insert format tools table tc help',
                toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist checklist | forecolor backcolor casechange removeformat | pagebreak | charmap emoticons | fullscreen  preview save print code| insertfile image media template link anchor codesample cloudlinksconverter| a11ycheck ltr rtl | showcomments addcomment',
                autosave_ask_before_unload: true,
                autosave_interval: '30s',
                autosave_prefix: '{path}{query}-{id}-',
                autosave_restore_when_empty: false,
                autosave_retention: '2m',
                importcss_append: true,
                templates: [{
                        title: 'New Table',
                        description: 'creates a new table',
                        content: '<div class="mceTmpl"><table width="98%%"  border="0" cellspacing="0" cellpadding="0"><tr><th scope="col"> </th><th scope="col"> </th></tr><tr><td> </td><td> </td></tr></table></div>'
                    },
                    {
                        title: 'Starting my story',
                        description: 'A cure for writers block',
                        content: 'Once upon a time...'
                    },
                    {
                        title: 'New list with dates',
                        description: 'New List with dates',
                        content: '<div class="mceTmpl"><span class="cdate">cdate</span><br /><span class="mdate">mdate</span><h2>My List</h2><ul><li></li><li></li></ul></div>'
                    }
                ],
                template_cdate_format: '[Date Created (CDATE): %m/%d/%Y : %H:%M:%S]',
                template_mdate_format: '[Date Modified (MDATE): %m/%d/%Y : %H:%M:%S]',
                height: 400,
                image_caption: true,
                quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
                noneditable_noneditable_class: 'mceNonEditable',
                toolbar_mode: 'sliding',
                contextmenu: 'link cut copy paste image imagetools table spellchecker lists',
                media_live_embeds: true,
                setup: function(editor) {
                    editor.on('change redo undo input', function(e) {
                        editor.save();
                    });

                    editor.ui.registry.addButton('cloudlinksconverter', {

                        text: "audio",
                        tooltip: 'cloud_link_converter',
                        onAction: () => $("#add_audio").click()
                    });
                },
                audio_template_callback: function(data) {
                    return '<audio preload="auto" controls>' + '\n<source src="' + data.source + '" />\n' +
                        '</audio>';
                }

            });

            function convert() {
                var google = $("#google_link").val();
                var microsoft = $("#onedrive_link").val();
                microsoft = microsoft.replace(/embed?/g, 'download?');
                var dropbox = $("#dropbox_link").val();
                dropbox = dropbox.replace(/www/g, 'dl');
                dropbox = dropbox.replace(/dl=0/g, 'dl=1');
                
                var sources = "";
                if ($("#google_link").val() !== "") {
                    var res = google.replace(/https:\/\/drive.google.com\/file\/d\//, '');
                    
                    console.log(res);
                    var googleDriveFileID = res[1];
                    sources = sources + '<source src="http://docs.google.com/uc?export=open&id=' + googleDriveFileID +
                        '#audio_lewaf.mp3" type="audio/mp3">';
                }
                if ($("#onedrive_link").val() !== "") {
                    sources = sources + '<source src="' + microsoft + '#audio_lewaf.mp3" type="audio/mp3">';
                }
                if ($("#dropbox_link").val() !== "") {
                    sources = sources + '<source src="' + dropbox + '#audio_lewaf.mp3" type="audio/mp3">';
                }

                var audio_embed_code = "<audio  class='custom-player' preload='auto' controls>" + sources + "</audio>";

                tinymce.activeEditor.execCommand('mceInsertContent', false, audio_embed_code);
            }
        </script>
@endswitch
