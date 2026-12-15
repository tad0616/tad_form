<{include file="$xoops_rootpath/modules/tad_form/templates/op_tad_form_fill_mail.tpl"}>

<div class="row g-3 mt-2">
    <{foreach from=$mail_test item=test}>
        <div class="col-md-6">
            <div class="tf-panel h-100 mb-0">
                <div class="d-flex flex-wrap gap-1 mb-2">
                    <span class="badge bg-info">To: <{$test.mail}></span>
                    <span class="badge bg-success"><{$test.title}></span>
                </div>
                <div><{$test.content}></div>
            </div>
        </div>
    <{/foreach}>
</div>
