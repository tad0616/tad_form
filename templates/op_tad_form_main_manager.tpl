<div class="table-responsive">
    <table class="table tf-table">
        <caption class="visually-hidden"><{$smarty.const._MD_TAD_FORM_MANAGER|default:''}></caption>
        <thead>
            <tr>
                <th scope="col"><{$smarty.const._MD_TAD_FORM_TITLE}></th>
                <th scope="col" class="text-nowrap"><{$smarty.const._MD_TAD_FORM_RESULT}></th>
                <th scope="col" class="text-nowrap"><{$smarty.const._MD_TAD_FORM_DATE}></th>
                <th scope="col" class="text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
                <th scope="col" class="text-nowrap text-center"><{$smarty.const._MD_TAD_FORM_COL_NUM}></th>
                <th scope="col" class="text-nowrap"><{$smarty.const._MD_TAD_FORM_OPTIONS}></th>
            </tr>
        </thead>
        <tbody>
        <{foreach from=$all_tad_form_main key=ofsn item=form}>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <span class="note"><{$ofsn|default:''}></span>
                        <form method="post" action="manager.php" class="d-inline">
                            <input type="hidden" name="op" value="tad_form_main_update_enable">
                            <input type="hidden" name="ofsn" value="<{$ofsn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                            <{if $form.enable|default:false}>
                                <input type="hidden" name="enable" value="0">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._MD_TAD_FORM_COL_ENABLE}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_06.gif" alt="<{$smarty.const._MD_TAD_FORM_COL_ENABLE}>"></button>
                            <{else}>
                                <input type="hidden" name="enable" value="1">
                                <button type="submit" class="tf-icon-toggle" title="<{$smarty.const._MD_TAD_FORM_COL_ACTIVE}>"><img src="<{$xoops_url}>/modules/tad_form/images/001_05.gif" alt="<{$smarty.const._MD_TAD_FORM_COL_ACTIVE}>"></button>
                            <{/if}>
                        </form>
                        <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$ofsn|default:''}>" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_FORM_SIGN_GROUP}>: <{if $form.sign_group_title|default:false}><{foreach from=$form.sign_group_title item=group_title name=sign_group_title}><{if !$smarty.foreach.sign_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}>" class="fw-semibold text-decoration-none"><{$form.title}></a>
                    </div>
                </td>
                <td>
                    <div class="tf-actions">
                        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_index&ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-info"><{$form.fill_count|string_format:'%d'}></a>
                        <a href="<{$xoops_url}>/modules/tad_form/excel.php?ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-info">Excel</a>
                        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_mail&ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-info">mail</a>
                        <{if $form.show_result|default:false}>
                            <img src="<{$xoops_url}>/modules/tad_form/images/show_result.png" alt="<{$smarty.const._MD_TAD_FORM_SHOW_RESULT}>" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_FORM_VIEW_RESULT_GROUP}>: <{if $form.view_result_group_title|default:false}><{foreach from=$form.view_result_group_title item=group_title name=view_result_group_title}><{if !$smarty.foreach.view_result_group_title.first}>、<{/if}><{$group_title|escape}><{/foreach}><{/if}>">
                        <{/if}>
                        <{if $form.multi_sign|default:false}>
                            <img src="<{$xoops_url}>/modules/tad_form/images/multi_sign.png" alt="<{$smarty.const._MD_TAD_FORM_MULTI_SIGN}>" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_FORM_MULTI_SIGN}>">
                        <{/if}>
                        <{if $form.allow_guest|default:false}>
                            <img src="<{$xoops_url}>/modules/tad_form/images/anonymous.png" alt="<{$smarty.const._MD_TAD_FORM_VISITORS_FILL}>" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_FORM_VISITORS_FILL}>">
                        <{/if}>
                    </div>
                </td>
                <td class="text-nowrap note"><{$form.start_date|truncate:16:'':true}><br><{$form.end_date|truncate:16:'':true}></td>
                <td>
                    <div class="tf-actions">
                        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
                        <form method="post" action="manager.php" class="d-inline">
                            <input type="hidden" name="op" value="copy">
                            <input type="hidden" name="ofsn" value="<{$ofsn|default:0|string_format:'%d'}>">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$toggle_token|default:''|escape}>">
                            <button type="submit" class="btn btn-sm btn-success"><{$smarty.const._MD_TAD_FORM_COPY_FORM}></button>
                        </form>
                        <{if !$form.enable}>
                            <a href="javascript:tad_form_main_destroy_func(<{$ofsn|default:''}>);" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                        <{/if}>
                    </div>
                </td>
                <td class="text-center fw-semibold"><{$form.col_count}></td>
                <td>
                    <div class="tf-actions">
                        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_index&ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-info"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT_ALL}></a>
                        <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_create&ofsn=<{$ofsn|default:''}>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_FORM_ADD_COL}>" aria-label="<{$smarty.const._MD_TAD_FORM_ADD_COL}>"><i class="fa fa-plus" aria-hidden="true"></i></a>
                    </div>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
</div>
<{$bar|default:''}>
