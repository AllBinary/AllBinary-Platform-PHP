<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class KeySpecFactory extends \java\lang\Object_ {
    public $DES = null;
    public $DESEDE = null;
    public $BLOWFISH = null;
    public static $jci_KeySpecFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_KeySpecFactory) {
            return;
        }
        self::$jci_KeySpecFactory = true;
        self::$instance = (new \org\allbinary\logic\system\security\crypt\jcehelper\KeySpecFactory())->jinit_KeySpecFactory_0();
    }

    public function initFields_KeySpecFactory() {
        $this->DES = 'DES';
        $this->DESEDE = 'DESede';
        $this->BLOWFISH = 'Blowfish';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_KeySpecFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_KeySpecFactory();
        return $this;
    }
    public function getInstance_2($algorithm, $keyData) {
        try {
            $tsUtil = \org\allbinary\TsUtil::getInstance_0();
            if (($tsUtil->compareTo_2($algorithm, $this->DES) == 0)) {
                return (new \javax\crypto\spec\DESKeySpec())->jinit_DESKeySpec_1($keyData);
            } else if (($tsUtil->compareTo_2($algorithm, $this->DESEDE) == 0)) {
                return (new \javax\crypto\spec\DESedeKeySpec())->jinit_DESedeKeySpec_1($keyData);
            } else {
                throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            }
        } catch (\Throwable $jxN66864) {
            $jcN66864 = \JR::caught($jxN66864);
            if (($jcN66864 instanceof \java\lang\Exception)) {
                $e = $jcN66864;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN66864;
            }
        }
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\KeySpecFactory::jclinit();

