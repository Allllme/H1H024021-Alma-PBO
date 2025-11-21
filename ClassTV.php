<?php
interface kontrolTv {
    public function hidupkan($hidup);
    public function pindahChannel($channel);
    public function keraskanVolume($tambah);
    public function pelankanVolume($kurangi);
}

class televisi implements kontrolTv {
    private $merek;
    private $hidup;
    private $saluran = ["RCTI", "SCTV", "INDOSIAR", "TPI", "ANTV", "TRANSTV", "TRANS7"];
    private $volume = 0;

    public function __construct($merek) {
        $this->merek = $merek;
    }

    public function hidupkan($hidup) {
        if ($hidup) {
            $this->hidup = true;
            echo "Televisi dihidupkan\n";
        } else {
            $this->hidup = false;
            echo "Televisi dimatikan\n";
        }
        echo "\n"; 
    }

    public function keraskanVolume($tambah) {
        if ($this->hidup) {
            $this->volume += $tambah;
            echo "Volume menjadi: " . $this->volume . "\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
        echo "\n";
    }

    public function pelankanVolume($kurangi) {
        if ($this->hidup) {
            $this->volume -= $kurangi;
            echo "Volume di set ke: " . $this->volume . "\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
        echo "\n";
    }

    public function pindahChannel($channel) {
        if ($this->hidup) {
            if ($channel >= 0 && $channel < count($this->saluran)) {
                echo "TV menjadi: " . $this->saluran[$channel] . "\n";
            } else {
                echo "Channel tidak tersedia\n";
            }
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
        echo "\n";
    }
}

class Main {
    public static function main() {
        $tvku = new televisi("SHARP");
        $tvku->hidupkan(true);
        $tvku->keraskanVolume(10);
        $tvku->pelankanVolume(3);
        $tvku->pindahChannel(5);
        $tvku->hidupkan(false);
    }
}
-
Main::main();
?>
