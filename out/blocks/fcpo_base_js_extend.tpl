[{$smarty.block.parent}]
[{capture assign="sPayoneBaseUrl"}]
    var payoneAjaxControllerUrl = '[{$oViewConf->fcpoGetAjaxControllerUrl()}]';
    var payoneAjaxStoken = '[{$oViewConf->getSessionChallengeToken()}]';
[{/capture}]
[{oxscript add=$sPayoneBaseUrl}]
[{oxscript include=$oViewConf->fcpoGetModuleJsPath('fcPayOne.js')}]
[{oxscript include=$oViewConf->fcpoGetApplePayLibraryUrl()}]
