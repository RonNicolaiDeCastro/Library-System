<?php
set_include_path(get_include_path() . PATH_SEPARATOR . 'phpseclib');
include('Net/SSH2.php');
use phpseclib\Net\SSH2;

//connecting to server with SSH
$ssh = new Net_SSH2('localhost');

if (!$ssh->login('root', '')) {
    exit('Login to Server Failed');
}else{
    echo "Login to Server Success";
}

//connecting to MySQL
if (!$ssh->exec('mysql -u root -pdbcwps \r\n')){
    exit('Login to MySQL Failed');
}else{
    echo "Login to MySQL Success";
}


