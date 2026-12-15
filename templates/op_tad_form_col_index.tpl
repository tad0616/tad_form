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

<h2><{$form.title}></h2>

<div><{$smarty.const._MD_TAD_FORM_SIGN_GROUP}>: <{if $form.sign_group_title|default:false}><{foreach from=$form.sign_group_title item=group_title name=sign_group_title}><{if !$smarty.foreach.sign_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}></div>
<div><{$smarty.const._MD_TAD_FORM_VIEW_RESULT_GROUP}>: <{if $form.view_result_group_title|default:false}><{foreach from=$form.view_result_group_title item=group_title name=view_result_group_title}><{if !$smarty.foreach.view_result_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}></div>
<div class="my-3">
    <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
    <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_index&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>" class="btn btn-sm btn-primary"><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}></a>
    <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>&ssn=<{$smarty.get.ssn|default:0|string_format:'%d'}>&code=<{$smarty.get.code|default:''|escape:'url'}>" class="btn btn-sm btn-success"><i class="fa fa-undo" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_BACK_TO_FORM}></a>
</div>

<div id="save_msg"></div>
<table class="table table-striped">
    <caption class="sr-only visually-hidden"><{$form.title}> <{$smarty.const._MD_TAD_FORM_COL_SORT}></caption>
    <thead>
        <tr>
            <th scope="col" nowrap><{$smarty.const._MD_TAD_FORM_COL_SORT}></th>
            <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_TITLE}> (<{$smarty.const._MD_TAD_FORM_COL_DESCRIPT}>)</th>
            <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_OPTIONS}></th>
            <th scope="col"><{$smarty.const._MD_TAD_FORM_COL_VAL}></th>
            <th scope="col" nowrap><{$smarty.const._MD_TAD_FORM_COL_CHK}></th>
            <th scope="col" nowrap><{$smarty.const._MD_TAD_FORM_COL_PUBLIC}></th>
            <th scope="col" nowrap><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
    </thead>

    <tbody id="sort">
        <{foreach from=$all_tad_form_col item=col}>
            <tr id="tr_<{$col.csn}>">
                <td nowrap>
                    <a href="javascript:tad_form_col_destroy_func(<{$col.csn}>);" class="text-danger" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-times" aria-hidden="true"></i></a>
                    <{$col.sort}>
                </td>
                <td>
                    <span class="question"><b><{$col.title}></b></span>
                    <span class="badge badge-primary bg-primary text-white p-1"><{$col.kind}></span>
                    <{if $col.func|default:false}><span class="badge badge-success bg-success text-white p-1"><{$col.func}></span><{/if}>
                    <br>
                    <span class="note"><{$col.descript}></span>
                </td>
                <td><{$col.size}></td>
                <td><{$col.val}></td>
                <td nowrap>
                    <form method="post" action="manager.php" class="d-inline">
                        <input type="hidden" name="op" value="change_chk">
                        <input type="hidden" name="csn" value="<{$col.csn|default:0|string_format:'%d'}>">
                        <input type="hidden" name="ofsn" value="<{$col.ofsn|default:0|string_format:'%d'}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                        <{if $col.chk|default:false}>
                            <input type="hidden" name="chk" value="0">
                            <button type="submit" class="btn btn-link p-0 border-0 align-baseline"><img src='<{$xoops_url}>/modules/tad_form/images/001_06.gif' alt='<{$smarty.const._YES}>'></button>
                        <{else}>
                            <input type="hidden" name="chk" value="1">
                            <button type="submit" class="btn btn-link p-0 border-0 align-baseline"><img src='<{$xoops_url}>/modules/tad_form/images/001_05.gif' alt='<{$smarty.const._NO}>'></button>
                        <{/if}>
                    </form>
                </td>
                <td nowrap>
                    <form method="post" action="manager.php" class="d-inline">
                        <input type="hidden" name="op" value="change_public">
                        <input type="hidden" name="csn" value="<{$col.csn|default:0|string_format:'%d'}>">
                        <input type="hidden" name="ofsn" value="<{$col.ofsn|default:0|string_format:'%d'}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                        <{if $col.public|default:false}>
                            <input type="hidden" name="public" value="0">
                            <button type="submit" class="btn btn-link p-0 border-0 align-baseline"><img src='<{$xoops_url}>/modules/tad_form/images/001_06.gif' alt='<{$smarty.const._YES}>'></button>
                        <{else}>
                            <input type="hidden" name="public" value="1">
                            <button type="submit" class="btn btn-link p-0 border-0 align-baseline"><img src='<{$xoops_url}>/modules/tad_form/images/001_05.gif' alt='<{$smarty.const._NO}>'></button>
                        <{/if}>
                    </form>
                </td>
                <td nowrap>
                    <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" style="cursor: s-resize;" alt="<{$smarty.const._MD_TREETABLE_SORT_PIC}>" title="<{$smarty.const._MD_TREETABLE_SORT_PIC}>">
                    <a href="manager.php?op=tad_form_col_create&ofsn=<{$ofsn|default:''}>&csn=<{$col.csn}>&mode=modify" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                </td>
            </tr>
        <{/foreach}>
    </tbody>
</table>

<div class="text-right text-end">
    <a href="manager.php?op=tad_form_col_create&ofsn=<{$ofsn|default:''}>" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_ADD_COL}></a>
</div>

<br style="clear:both">