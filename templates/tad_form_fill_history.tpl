<{if $history_fill|default:false}>
    <div class="tf-panel mt-4">
        <h3 class="h5 mb-3"><{$smarty.const._MD_TAD_FORM_HISTORY}></h3>
        <div class="table-responsive">
            <table class="table tf-table">
                <tbody>
                <{foreach from=$history_fill item=history}>
                    <tr>
                        <td><a href="index.php?op=tad_form_fill_show&ofsn=<{$history.ofsn}>&ssn=<{$history.ssn}>&code=<{$history.code}>"><{$history.fill_time}></a></td>
                        <td><{$history.man_name}></td>
                        <td><{$history.email}></td>
                        <td class="text-end">
                            <div class="tf-actions justify-content-end">
                                <a href="javascript:tad_form_fill_destroy_func(<{$history.ssn}>)" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                                <a href="<{$xoops_url}>/modules/tad_form/index.php?op=tad_form_fill_create&ofsn=<{$history.ofsn}>&ssn=<{$history.ssn|default:0}>&code=<{$history.code|default:''}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
                </tbody>
            </table>
        </div>
    </div>
<{/if}>
