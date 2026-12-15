<{foreach from=$all_tad_form_main key=ofsn item=form}>
    <div class="tf-form-card">
        <h3 class="tf-form-card-title"><{$form.title}></h3>
        <div class="tf-form-card-meta">
            <{if $form.multi_sign|default:false}>
                <span class="badge bg-success"><i class="fa fa-check-square-o" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_MULTI_SIGN}></span>
            <{/if}>
            <span><{$smarty.const._MD_TAD_FORM_FORMAT_SIGN_DATE|sprintf:$form.start_date:$form.end_date}></span>
        </div>
        <{if $form.content|default:false}>
            <div class="tf-form-card-body"><{$form.content}></div>
        <{/if}>
        <div class="row g-2">
            <div class="col-lg-6 d-grid">
                <a href="index.php?op=tad_form_fill_create&ofsn=<{$ofsn|default:''}>" class="btn btn-primary <{if !$form.can_fill}>disabled<{/if}>" <{if !$form.can_fill}>aria-disabled="true"<{/if}>><{if $form.can_fill|default:false}><{if $xoopsModuleConfig.show_amount && $form.fill_count}><{$smarty.const._MD_TAD_FORM_SIGN_NOW|sprintf:$form.title:$form.fill_count}><{else}><{$smarty.const._MD_TAD_FORM_SIGNNOW|sprintf:$form.title}><{/if}><{else}><{$smarty.const._MD_TAD_FORM_CANT_SIGN|sprintf:$form.title}><{/if}></a>
            </div>
            <div class="col-lg-6 d-grid">
                <a href="index.php?op=tad_form_fill_index&ofsn=<{$ofsn|default:''}>" class="btn btn-info <{if !$form.can_view_result}>disabled<{/if}>" <{if !$form.can_view_result}>aria-disabled="true"<{/if}>><{if $form.can_view_result|default:false}><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}><{else}><{$smarty.const._MD_TAD_FORM_CANT_VIEW_RESULT}><{/if}></a>
            </div>
        </div>
    </div>
<{foreachelse}>
    <div class="tf-panel text-center py-5">
        <h3 class="mb-3"><{$smarty.const._MD_TAD_FORM_EMPTY}></h3>
        <{if $smarty.session.tad_form_adm|default:false || $smarty.session.tad_form_col_manager|default:false}>
            <div class="bar my-0">
                <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create" class="btn btn-primary"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_ADD}></a>
            </div>
        <{/if}>
    </div>
<{/foreach}>
