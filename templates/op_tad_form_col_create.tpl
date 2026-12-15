<div class="tf-page-header">
    <div>
        <h2 class="tf-page-title"><{$form.title}></h2>
    </div>
    <div class="tf-actions">
        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_index&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-info"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT_ALL}></a>
        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_index&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-primary"><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}></a>
        <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>&ssn=<{$smarty.get.ssn|default:0|string_format:'%d'}>&code=<{$smarty.get.code|default:''|escape:'url'}>" class="btn btn-sm btn-success"><i class="fa fa-undo" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_BACK_TO_FORM}></a>
    </div>
</div>

<form action="manager.php" method="post" id="myForm" enctype="multipart/form-data" role="form">
    <div class="tf-panel">
        <div class="row mb-3">
            <label class="col-sm-2 col-form-label text-sm-end fw-semibold" for="title">
                <{$smarty.const._MD_TAD_FORM_COL_TITLE}><{$sort|default:''}>
            </label>
            <div class="col-sm-10">
                <input type="text" name="title" id="title" value="<{$title|default:''}>" class="form-control">
            </div>
        </div>

        <div class="row mb-0">
            <label class="col-sm-2 col-form-label text-sm-end fw-semibold" for="descript">
                <{$smarty.const._MD_TAD_FORM_COL_DESCRIPT}>
            </label>
            <div class="col-sm-10">
                <textarea name="descript" id="descript" class="form-control" rows="4"><{$descript|default:''}></textarea>
            </div>
        </div>
    </div>

    <div class="tf-panel">
        <div class="row g-3 mb-3 align-items-center">
            <label class="col-sm-2 col-form-label text-sm-end fw-semibold" for="kind">
                <{$smarty.const._MD_TAD_FORM_COL_KIND}>
            </label>
            <div class="col-sm-3">
                <select name="kind" id="kind" size="1" class="form-select" onchange="toggleInput()">
                    <option value="text" <{if $kind=="text"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_TEXT}></option>
                    <option value="radio" <{if $kind=="radio"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_RADIO}></option>
                    <option value="checkbox" <{if $kind=="checkbox"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_CHECKBOX}></option>
                    <option value="select" <{if $kind=="select"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_SELECT}></option>
                    <option value="textarea" <{if $kind=="textarea"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_TEXTAREA}></option>
                    <option value="upload" <{if $kind=="upload"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_UPLOAD}></option>
                    <option value="date" <{if $kind=="date"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_DATE}></option>
                    <option value="datetime" <{if $kind=="datetime"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_DATETIME}></option>
                    <option value="show" <{if $kind=="show"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_SHOW}></option>
                </select>
            </div>
            <label class="col-sm-2 col-form-label text-sm-end fw-semibold options" for="col_size" <{if $kind != 'radio' && $kind != 'checkbox' && $kind != 'select' && $kind != 'upload'}>style="display: none;"<{/if}>>
                <{$smarty.const._MD_TAD_FORM_COL_OPTIONS}>
            </label>
            <div class="col-sm-5 options" <{if $kind != 'radio' && $kind != 'checkbox' && $kind != 'select' && $kind != 'upload'}>style="display: none;"<{/if}>>
                <input type="text" name="size" id="col_size" value="<{if $size|default:false}><{$size|default:''}><{elseif $kind=="upload"}>.pdf,.jpg,.png,.gif,.docx,.pptx,.xlsx,.odt,.zip<{/if}>" class="form-control" placeholder="<{$smarty.const._MD_TAD_FORM_COL_NOTE}>" data-bs-toggle="tooltip" data-bs-html="true" title="<{$smarty.const._MD_TAD_FORM_COL_NOTE}>">
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold" for="col_public"><{$smarty.const._MD_TAD_FORM_COL_PUBLIC}></label>
                <select name="public" id="col_public" size="1" class="form-select">
                    <option value="1" <{if $public=="1"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_PUBLIC1}></option>
                    <option value="0" <{if $public!="1"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_PUBLIC0}></option>
                </select>
                <input type="hidden" name="sort" value="<{$sort|default:''}>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold" for="col_chk"><{$smarty.const._MD_TAD_FORM_COL_CHK}></label>
                <select name="chk" id="col_chk" size="1" class="form-select">
                    <option value="1" <{if $chk=="1"}>selected<{/if}>><{$smarty.const._YES}></option>
                    <option value="0" <{if $chk!="1"}>selected<{/if}>><{$smarty.const._NO}></option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold" for="func"><{$smarty.const._MD_TAD_FORM_COL_FUNC}></label>
                <select name="func" id="func" size="1" class="form-select">
                    <option value="" <{if $func==""}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_NO_FUN}></option>
                    <option value="sum" <{if $func=="sum"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_SUM}></option>
                    <option value="avg" <{if $func=="avg"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_AVG}></option>
                    <option value="count" <{if $func=="count"}>selected<{/if}>><{$smarty.const._MD_TAD_FORM_COL_COUNT}></option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold" for="val"><{$smarty.const._MD_TAD_FORM_COL_VAL}></label>
                <input type="text" name="val" id="val" value="<{$val|default:''}>" class="form-control">
            </div>
        </div>
    </div>

    <div class="bar">
        <{$token_form|default:''}>
        <{if $smarty.get.mode|default:false}>
            <input type="hidden" name="mode" value="<{$smarty.get.mode|escape}>">
        <{else}>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="stop_tad_col_create" id="stop_tad_col_create" value="1">
                <label class="form-check-label" for="stop_tad_col_create"><{$smarty.const._MD_TAD_FORM_COL_END}></label>
            </div>
        <{/if}>
        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <input type="hidden" name="csn" value="<{$csn|default:''}>">
        <input type="hidden" name="ofsn" value="<{$ofsn|default:''}>">

        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>
</form>

<script>
    function toggleInput() {
        var kindSelect = document.getElementById('kind');
        var optionsInputs = document.getElementsByClassName('options');
        var selectedValue = kindSelect.value;

        for (var i = 0; i < optionsInputs.length; i++) {
            if (selectedValue === 'radio' || selectedValue === 'checkbox' || selectedValue === 'select' || selectedValue === 'upload') {
                optionsInputs[i].style.display = 'block';
            } else {
                optionsInputs[i].style.display = 'none';
            }
        }
    }
</script>
