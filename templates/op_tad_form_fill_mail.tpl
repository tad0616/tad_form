<form action="<{$xoops_url}>/modules/tad_form/manager.php" method="post" id="myForm" role="form">
    <div class="tf-panel">
        <div class="mb-3">
            <label class="form-label fw-semibold" for="mail_title"><{$smarty.const._MD_TAD_FORM_MAIL_TITLE}></label>
            <input type="text" name="title" id="mail_title" class="form-control" value="<{$form.title|sprintf:$smarty.const._MD_TAD_FORM_MAIL_FORMAT_TITLE}>" placeholder="<{$smarty.const._MD_TAD_FORM_MAIL_TITLE}>">
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-10">
                <{$editor|default:''}>
            </div>
            <div class="col-lg-2">
                <div class="mb-2">
                    <span class="badge bg-danger"><{$smarty.const._MD_TAD_FORM_SEND_TAG}></span>
                </div>
                <div class="note">{name}</div>
                <{foreach from=$form.col key=csn item=col}>
                    <div class="note">{<{$col.title}>}</div>
                <{/foreach}>
            </div>
        </div>

        <div class="pt-3 border-top">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="checkAll" checked>
                <label class="form-check-label fw-semibold" for="checkAll">全選</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="send_test" id="test" value="1">
                <label class="form-check-label fw-semibold" for="test"><{$smarty.const._MD_TAD_FORM_MAIL_TEST}></label>
            </div>
            <{foreach from=$form.all_apply key=ssn item=fill}>
                <div class="form-check form-check-inline">
                    <input class="form-check-input email" type="checkbox" name="email_ssn[<{$ssn|default:''}>]" id="email-<{$ssn|default:''}>" value="<{$fill.email}>" checked>
                    <label class="form-check-label" for="email-<{$ssn|default:''}>"><{$fill.man_name}></label>
                </div>
            <{/foreach}>
        </div>
    </div>

    <div class="bar">
        <{$token_form|default:''}>
        <input type="hidden" name="op" value="tad_form_fill_send">
        <input type="hidden" name="ofsn" value="<{$form.ofsn}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane" aria-hidden="true"></i> <{$smarty.const._MD_TAD_FORM_SEND}></button>
    </div>
</form>

<script type="text/javascript">
    $(document).ready(function(){
        $("#checkAll").on('change', function() {
            $(".email").each(function() {
                $(this).prop("checked", $("#checkAll").prop('checked'));
            });
        });
    });
</script>
