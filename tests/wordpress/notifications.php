<?php
// Transport outcomes are in-process doubles; never contacts SMTP or an inbox.
$dir=sys_get_temp_dir().'/bbl-notifications-'.bin2hex(random_bytes(6));mkdir($dir);
$checks=0;
function check($ok,$message){global $checks;$checks++;if(!$ok)throw new RuntimeException($message);}
function request($mode,$transport){
    global $dir;
    $p=proc_open([PHP_BINARY,__DIR__.'/persistence-worker.php',$dir,$mode,$transport],[1=>['pipe','w'],2=>['pipe','w']],$pipes);
    $out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);
    if(proc_close($p)!==0)throw new RuntimeException($err);return $out;
}
try {
    foreach(['disabled'=>'disabled','false'=>'disabled','string_true'=>'disabled','accepted'=>'accepted_unverified','rejected'=>'failed','exception'=>'failed'] as $transport=>$expected){
        file_put_contents($dir.'/store.json',json_encode(['options'=>[],'sessions'=>[],'mail_calls'=>0]));
        file_put_contents($dir.'/answer.json',request('conversation',$transport));
        $r=json_decode(request('lead',$transport),true);
        check($r['persisted']===true && $r['delivery_status']===$expected,"$transport persists accurate status");
        check($r['delivery_verified']===false,"$transport never claims inbox delivery");
        $retry=json_decode(request('lead',$transport),true);
        $s=json_decode(file_get_contents($dir.'/store.json'),true);
        check($retry['id']===$r['id'] && count($s['options'])===1,"$transport idempotent lead");
        check($s['mail_calls']===($expected==='disabled'?0:1),"$transport no unexpected or duplicate notification");
        check($expected==='disabled' || $s['stored_before_mail']===true,"$transport durable before transport");
        check(strpos(request('admin',$transport),'No Verified Match | '.$expected)!==false,"$transport admin status");
    }
} finally {
    foreach(['store.json','answer.json'] as $file){if(is_file($dir.'/'.$file))unlink($dir.'/'.$file);}rmdir($dir);
}
echo "$checks notification contract checks passed; no external delivery attempted\n";
