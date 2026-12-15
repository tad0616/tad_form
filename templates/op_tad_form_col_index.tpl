<{$jquery|default:''}>
<script>
    $().ready(function(){
        $("#sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
            var order = $(this).sortable("serialize") + '&XOOPS_TOKEN_REQUEST=<{$sort_token|default:''|escape:'url'}>';
            $.post("<{$xoops_url}>/modules/tad_form/save_sort.php?ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>", order, function(theResponse){
                $("#save_msg").html(theResponse);
            });
        }
        });
    });
</script>

<div class="tf-page-header">
    <div>
        <h2 class="tf-page-title"><{$form.title}></h2>
        <div class="tf-page-meta">
            <div><{$smarty.const._MD_TAD_FORM_SIGN_GROUP}>: <{if $form.sign_group_title|default:false}><{foreach from=$form.sign_group_title item=group_title name=sign_group_title}><{if !$smarty.foreach.sign_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}></div>
            <div><{$smarty.const._MD_TAD_FORM_VIEW_RESULT_GROUP}>: <{if $form.view_result_group_title|default:false}><{foreach from=$form.view_result_group_title item=group_title name=view_result_group_title}><{if !$smarty.foreach.view_result_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}></div>
        </div>
    </div>
    <div class="tf-actions">
        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_index&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-primary"><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}></a>
        <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>&ssn=<{$smarty.get.ssn|default:0|string_format:'%d'}>&code=<{$smarty.get.code|default:''|escape:'url'}>" class="btn btn-sm btn-success"><i class="fa fa-undo" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_BACK_TO_FORM}></a>
    </div>
</div>

<div id="save_msg" class="mb-2"></div>
<div class="table-responsive">
    <table class="table tf-table">
        <caption class="visually-hidden"><{$form.title}> <{$smarty.const._MD_TAD_FORM_COL_SORT}></caption>
        <thead>
            <tr>
                <th scope="col" class="text-nowrap"><{$smarty.const._MD_TAD_FORM_COL_SORT}></th>
                <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_TITLE}> (<{$smarty.const._MD_TAD_FORM_COL_DESCRIPT}>)</th>
                <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_OPTIONS}></th>
                <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_VAL}></th>
                <th scope="col" class="text-nowrap text-center"><{$smarty.const._MD_TAD_FORM_COL_CHK}></th>
                <th scope="col" class="text-nowrap text-center"><{$smarty.const._MD_TAD_FORM_COL_PUBLIC}></th>
                <th scope="col" class="text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
            </tr>
        </thead>
        <tbody id="sort">
            <{foreach from=$all_tad_form_col item=col}>
                <tr id="tr_<{$col.csn}>">
                    <td class="text-nowrap">
                        <a href="javascript:tad_form_col_destroy_func(<{$col.csn}>);" class="tf-icon-toggle text-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>"><i class="fa fa-times" aria-hidden="true"></i></a>
                        <span><{$col.sort}></span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="question"><{$col.title}></span>
                            <span class="badge bg-primary"><{$col.kind}></span>
                            <{if $col.func|default:false}><span class="badge bg-success"><{$col.func}></span><{/if}>
                        </div>
                        <{if $col.descript|default:false}>
                            <div class="note mt-1"><{$col.descript}></div>
                        <{/if}>
                    </td>
                    <td><{$col.size}></td>
                    <td><{$col.val}></td>
                    <td class="text-nowrap text-center">
                        <form method="post" action="manager.php" class="d-inline">
                            <input type="hidden" name="op" value="change_chk">
                            <input type="hidden" name="csn" value="<{$col.csn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="ofsn" value="<{$col.ofsn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                            <{if $col.chk|default:false}>
                                <input type="hidden" name="chk" value="0">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._YES}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_06.gif" alt="<{$smarty.const._YES}>"></button>
                            <{else}>
                                <input type="hidden" name="chk" value="1">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._NO}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_05.gif" alt="<{$smarty.const._NO}>"></button>
                            <{/if}>
                        </form>
                    </td>
                    <td class="text-nowrap text-center">
                        <form method="post" action="manager.php" class="d-inline">
                            <input type="hidden" name="op" value="change_public">
                            <input type="hidden" name="csn" value="<{$col.csn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="ofsn" value="<{$col.ofsn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                            <{if $col.public|default:false}>
                                <input type="hidden" name="public" value="0">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._YES}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_06.gif" alt="<{$smarty.const._YES}>"></button>
                            <{else}>
                                <input type="hidden" name="public" value="1">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._NO}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_05.gif" alt="<{$smarty.const._NO}>"></button>
                            <{/if}>
                        </form>
                    </td>
                    <td class="text-nowrap">
                        <div class="tf-actions">
                            <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" style="cursor: s-resize;" alt="<{$smarty.const._MD_TREETABLE_SORT_PIC}>" title="<{$smarty.const._MD_TREETABLE_SORT_PIC}>">
                            <a href="manager.php?op=tad_form_col_create&ofsn=<{$ofsn|default:''}>&csn=<{$col.csn}>&mode=modify" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                        </div>
                    </td>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end mt-3">
    <a href="manager.php?op=tad_form_col_create&ofsn=<{$ofsn|default:''}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_ADD_COL}></a>
</div>
