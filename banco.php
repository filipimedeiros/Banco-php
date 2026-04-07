<?php

$titular = "Filipi Medeiros";
$saldo = 1000;

do{
    echo str_repeat("*", 20)  . "\n";
    echo "Titular: $titular \n";
    echo "Saldo: $saldo \n";
    echo str_repeat("*",20) . "\n";

    echo "1: Colsultar saldo \n";
    echo "2: Depositar \n";
    echo "3: Sacar \n";
    echo "4: Sair \n";

    $numero = (int) fgets(STDIN);


    if ($numero === 1) {
        echo "Saldo: $saldo \n";
    }elseif ($numero === 2) {
        echo "Digite o valor para depósito \n";
        $valorDeposito = (float) fgets(STDIN);
        $saldo += $valorDeposito;
        echo "Seu saldo agora é: $saldo \n";
    }elseif ($numero === 3){
        echo "Digite o valor do saque \n";
        $valorSaque = (float) fgets(STDIN);
        if($valorSaque > $saldo){
            echo "Saldo insuficiente";
        }else{
            $saldo -= $valorSaque;
            echo "Seu saldo agora é : $saldo \n";
        }
    }elseif($numero === 4){
        echo "Obrigado por usar o nosso banco";
    }else{
        echo "Opção inválida";
    }
} while ($numero != 4);