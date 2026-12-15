<div class="tf-page-header">
    <div>
        <h2 class="tf-page-title"><{$form.title}></h2>
        <{if $form.content|default:false}>
            <div class="tf-page-meta"><{$form.content}></div>
        <{/if}>
    </div>
    <div class="tf-actions">
        <{if $is_form_owner|default:false}>
            <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_main_create&ofsn=<{$form.ofsn}>" class="btn btn-sm btn-warning"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT}></a>
            <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_index&ofsn=<{$form.ofsn}>" class="btn btn-sm btn-info"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_EDIT_ALL}></a>
            <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_fill_index&ofsn=<{$form.ofsn}>" class="btn btn-sm btn-primary"><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}></a>
        <{elseif $form.can_view_result && $code}>
            <a href="index.php?op=tad_form_fill_show&ofsn=<{$form.ofsn}>&code=<{$code|default:''}>" class="btn btn-sm btn-info"><i class="fa fa-list-alt" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_VIEW_RESULT}></a>
        <{/if}>
    </div>
</div>

<form action="<{$xoops_url}>/modules/tad_form/index.php" method="post" name="myForm" id="myForm" enctype="multipart/form-data" role="form">
    <{if $form.kind=="application" || ($form.show_result==1 && $form.can_view_result)}>
        <{if $form.kind=="application" && $form.all_apply}>
            <div class="tf-panel">
                <h4 class="h5 mb-3"><{$smarty.const._MD_TAD_FORM_OK_LIST}></h4>
                <div class="row g-2">
                <{foreach from=$form.all_apply key=email item=fill}>
                    <div class="col-sm-4"><{$fill.email}>@<{$fill.fill_time}></div>
                <{/foreach}>
                </div>
            </div>
        <{/if}>
    <{/if}>

    <div class="tf-required-legend">
        <img src="<{$xoops_url}>/modules/tad_form/images/star.png" alt="<{$smarty.const._MD_TAD_FORM_NEED_SIGN}>">
        <span><{$smarty.const._MD_TAD_FORM_IS_NEED_SIGN}></span>
    </div>

    <{foreach from=$form.col key=csn item=col name=form_col}>
        <div class="tf-question-block">
            <div class="q_col">
                <div>
                    <{if $col.kind=="show"}>
                        <div class="fw-bold"><{$col.title}></div>
                        <{$col.descript}>
                    <{else}>
                        <span class="question">
                            <{$smarty.foreach.form_col.iteration}>.
                            <{if $col.chk|default:false}>
                                <img src="<{$xoops_url}>/modules/tad_form/images/star.png" alt="<{$smarty.const._MD_TAD_FORM_NEED_SIGN}>" class="mx-1">
                            <{/if}>
                            <{$col.title}>
                        </span>
                        <{if $col.descript|default:false}><span class="note ms-1">(<{$col.descript}>)</span><{/if}>
                    <{/if}>
                </div>
                <{if $is_form_owner|default:false}>
                    <a href="<{$xoops_url}>/modules/tad_form/manager.php?op=tad_form_col_create&ofsn=<{$form.ofsn}>&csn=<{$csn|default:''}>&mode=update" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                <{/if}>
            </div>
            <div class="tf-answer-body">
                <{$col.col_form}>
            </div>
        </div>
    <{/foreach}>

    <{$token_form|default:''}>
    <input type="hidden" name="ssn" value="<{$ssn|default:''}>">
    <input type="hidden" name="code" value="<{$code|default:''}>">
    <input type="hidden" name="ofsn" value="<{$form.ofsn}>">
    <input type="hidden" name="op" value="tad_form_value_save">

    <div class="tf-panel mt-4">
        <{if $form.captcha|default:false}>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-4 col-form-label text-sm-end fw-semibold" for="security_images_<{$form.ofsn}>">
                    <{$captcha_question|default:''|escape}>
                </label>
                <div class="col-sm-3">
                    <input type="text" name="security_images_<{$form.ofsn}>" id="security_images_<{$form.ofsn}>" class="form-control validate[required]" inputmode="numeric" autocomplete="off" required>
                </div>
            </div>
        <{/if}>

        <div class="row g-3 align-items-start">
            <div class="col-md-4">
                <label class="form-label fw-semibold" for="man_name"><{$smarty.const._MD_TAD_FORM_MAN_NAME}></label>
                <input type="text" name="man_name" id="man_name" class="form-control validate[required]" value="<{if $man_name|default:false}><{$man_name|default:''|escape}><{else}><{$smarty.session.now_user.name|default:''|escape}><{/if}>">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold" for="tfemail"><{$smarty.const._MD_TAD_FORM_EMAIL}></label>
                <input type="text" name="email" id="tfemail" class="form-control validate[required]" value="<{if $email|default:false}><{$email|default:''|escape}><{else}><{$smarty.session.now_user.email|default:''|escape}><{/if}>">
                <div class="tf-tip-text"><{$smarty.const._MD_TAD_FORM_EMAIL_TIP}></div>
            </div>
            <div class="col-md-3 d-grid align-self-center">
                <button type="submit" name="submit" class="btn btn-primary mt-md-3"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_SUBMIT_FORM}></button>
            </div>
        </div>
    </div>
</form>

<{include file="$xoops_rootpath/modules/tad_form/templates/tad_form_fill_history.tpl"}>
