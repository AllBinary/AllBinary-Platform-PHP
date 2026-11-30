<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\generator;

class PaymentIdGenerator extends \org\allbinary\data\generator\UniqueIdGenerator {
    public $IDFILE = null;
    public static $jci_PaymentIdGenerator = false;

    public static function jclinit() {
        if (self::$jci_PaymentIdGenerator) {
            return;
        }
        self::$jci_PaymentIdGenerator = true;
    }

    public function initFields_PaymentIdGenerator() {
        $this->IDFILE = 'paymentId';
        return $this;
    }
    public function jinit_PaymentIdGenerator_0() {
        $this->jinit_UniqueIdGenerator_0();
        $this->initFields_PaymentIdGenerator();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH);
        $stringBuffer->append_1($this->IDFILE);
        $stringBuffer->append_1(\org\allbinary\data\generator\UniqueIdGenerator::$EXT);
        parent::setFile_2($stringBuffer->toString_0(), $this->IDFILE);
        return $this;
    }
}

\org\allbinary\data\generator\PaymentIdGenerator::jclinit();

