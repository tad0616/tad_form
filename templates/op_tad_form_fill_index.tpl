<{$bootstrap_table|default:''}>

<div class="tf-page-header">
    <div>
        <{if $form.title|default:false}>
            <h2 class="tf-page-title"><{$form.title}></h2>
        <{else}>
            <h2 class="visually-hidden">report</h2>
        <{/if}>
    </div>
    <div class="tf-actions">
        <{if $is_form_owner|default:false}>
            <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
            <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_index&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-info"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT_ALL}></a>
        <{/if}>
        <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>&ssn=<{$smarty.get.ssn|default:0|string_format:'%d'}>&code=<{$smarty.get.code|default:''|escape:'url'}>" class="btn btn-sm btn-success"><i class="fa fa-undo" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_BACK_TO_FORM}></a>
    </div>
</div>

<{if $form.can_view_result|default:false}>
    <table id="result-table" class="table tf-table" data-toggle="table" data-pagination="true" data-page-size="20" data-page-list="[10, 20, 50, 100, All]" data-search="true" data-mobile-responsive="true" data-sticky-header="true" data-fixed-columns="true" data-fixed-number="<{if $form.kind == "application"}>2<{else}>1<{/if}>">
        <caption class="visually-hidden"><{$form.title|default:''}> <{$smarty.const._MD_TAD_FORM_ANALYSIS_RESULT|default:''}></caption>
        <thead>
            <tr>
                <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_WHO}></th>
                <{if $form.kind == "application"}>
                    <th scope="col" data-sortable="false"><{$smarty.const._MD_TAD_FORM_KIND1_OK}></th>
                <{/if}>
                <{foreach from=$form.col key=csn item=col}>
                    <{if $col.public || $is_form_owner|default:false}>
                        <th scope="col" style="max-width:20rem; overflow: hidden;"><{$col.title}></th>
                    <{/if}>
                <{/foreach}>
            </tr>
        </thead>
        <tbody>
        <{foreach from=$all_tad_form_fill key=ssn item=fill}>
            <tr>
                <td class="text-center">
                    <{if $is_form_owner|default:false}>
                        <a href="index.php?op=tad_form_fill_show&ofsn=<{$fill.ofsn}>&code=<{$fill.code|escape:'url'}>" target="_blank"><{$fill.man_name}></a>
                    <{else}>
                        <{$fill.man_name}>
                    <{/if}>
                    <div class="note" style="font-size: 0.8rem;"><{$fill.fill_time}></div>
                </td>
                <{if $form.kind == "application"}>
                    <td class="text-center">
                        <label for="result_col_<{$ssn|default:''}>" class="visually-hidden"><{$smarty.const._MD_TAD_FORM_KIND1_OK}></label>
                        <input type="checkbox" class="form-check-input" name="result_col[<{$ssn|default:''}>]" id="result_col_<{$ssn|default:''}>" data-ssn="<{$ssn|default:''}>" value="1" <{if $fill.result_col == 1}>checked<{/if}> <{if !($is_form_owner|default:false)}>disabled<{/if}>>
                    </td>
                <{/if}>
                <{foreach from=$fill.form.col key=csn item=col}>
                    <{if $col.kind!="" && ($col.public || $is_form_owner|default:false)}>
                        <td style="max-width:20rem; white-space: unset;">
                        <{if $col.kind=="upload"}>
                            <{$fill.ans.$csn|default:''}>
                        <{elseif $col.kind=="checkbox"}>
                            <{$fill.ans.$csn|default:''|replace:';':"\n"|escape|nl2br}>
                        <{elseif $col.kind=="textarea"}>
                            <{$fill.ans.$csn|default:''|escape|nl2br}>
                        <{else}>
                            <{$fill.ans.$csn|default:''|escape}>
                        <{/if}>
                        </td>
                    <{/if}>
                <{/foreach}>
            </tr>
        <{/foreach}>
        </tbody>
    </table>

    <{if $analysis|default:false}>
        <div class="tf-panel mt-4">
            <h3 class="h4 mb-3"><{$smarty.const._MD_TAD_FORM_ANALYSIS}></h3>
            <div class="table-responsive">
                <table class="table tf-table mb-0">
                    <caption class="visually-hidden"><{$smarty.const._MD_TAD_FORM_ANALYSIS}></caption>
                    <thead>
                        <tr>
                            <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_TITLE}></th>
                            <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_FUNC}></th>
                            <th scope="col"><{$smarty.const._MD_TAD_FORM_ANALYSIS_RESULT}></th>
                        </tr>
                    </thead>
                    <tbody>
                    <{foreach from=$analysis item=data}>
                        <{if $data.func|default:false}>
                            <tr>
                                <td><{$data.title}></td>
                                <td><span class="badge bg-info"><{$data.func}></span></td>
                                <td>
                                <{if $data.func=="count"}>
                                    <ul class="list-unstyled mb-0">
                                    <{foreach from=$data.val key=option item=val}>
                                        <li><{$option|default:''|escape}> = <{$val|default:''|escape}></li>
                                    <{/foreach}>
                                    </ul>
                                <{else}>
                                    <{$data.val}>
                                <{/if}>
                                </td>
                            </tr>
                        <{/if}>
                    <{/foreach}>
                    </tbody>
                </table>
            </div>
        </div>
    <{/if}>
<{else}>
    <div class="alert alert-danger text-center">
        <h3 class="h5 mb-0"><{$smarty.const._MD_TAD_FORM_CANT_VIEW_RESULT}></h3>
    </div>
<{/if}>

<{if $form.kind == "application" && $is_form_owner|default:false}>
    <div id="update-message" style="display: none; position: absolute; padding: 0.5rem 0.75rem; background-color: #0a3d91; color: #ffffff; border-radius: 0.375rem; z-index: 1000;">更新成功</div>
    <script>
        $(document).ready(function() {
            $('#result-table').on('post-body.bs.table', function () {
                $('input[name^="result_col"]').off('change').on('change', function() {
                    var checkbox = $(this);
                    var ssn = checkbox.data('ssn');
                    var admitted = this.checked ? 1 : 0;

                    $.ajax({
                        url: 'manager.php',
                        method: 'POST',
                        data: {
                            op: 'update_result',
                            ofsn: '<{$form.ofsn|default:0|string_format:'%d'}>',
                            ssn: ssn,
                            admitted: admitted,
                            XOOPS_TOKEN_REQUEST: '<{$result_token|default:''|escape:'javascript'}>'
                        },
                        success: function(response) {
                            showMessage(checkbox);
                        },
                        error: function(xhr, status, error) {
                            console.error('更新失敗:', error);
                        }
                    });
                });
            }).trigger('post-body.bs.table');

            function showMessage(checkbox) {
                var message = $('#update-message');
                if (message.length === 0) {
                    message = $('<div id="update-message" style="display: none; position: absolute; padding: 0.5rem 0.75rem; background-color: #0a3d91; color: #ffffff; border-radius: 0.375rem; z-index: 1000;">更新成功</div>');
                    $('body').append(message);
                }
                var position = checkbox.offset();
                message.css({
                    left: position.left - 250,
                    top: position.top - 350
                }).fadeIn(300);

                setTimeout(function() {
                    message.fadeOut(300);
                }, 1000);
            }
        });
    </script>
<{/if}>
