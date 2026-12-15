<div class="tf-page-header">
    <div>
        <h2 class="tf-page-title"><{$form.title}></h2>
        <{if $form.content|default:false}>
            <div class="tf-page-meta"><{$form.content}></div>
        <{/if}>
    </div>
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
            <{if $col.kind!=""}>
                <div style="max-width:40rem; white-space: unset;">
                <{if $col.kind=="upload"}>
                    <{$ans.$csn|default:''}>
                <{elseif $col.kind=="checkbox"}>
                    <{$ans.$csn|default:''|replace:';':"\n"|escape|nl2br}>
                <{elseif $col.kind=="textarea"}>
                    <{$ans.$csn|default:''|escape|nl2br}>
                <{else}>
                    <{$ans.$csn|default:''|escape}>
                <{/if}>
                </div>
            <{/if}>
        </div>
    </div>
<{/foreach}>

<div class="bar">
    <a href="index.php?op=tad_form_fill_create&ofsn=<{$smarty.get.ofsn|default:0|string_format:'%d'}>&ssn=<{$smarty.get.ssn|default:0|string_format:'%d'}>&code=<{$smarty.get.code|default:''|escape:'url'}>" class="btn btn-success"><i class="fa fa-undo" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_BACK_TO_FORM}></a>
</div>

<{include file="$xoops_rootpath/modules/tad_form/templates/tad_form_fill_history.tpl"}>
