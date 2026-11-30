<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\generator;

class QuoteRequestIdGenerator extends \org\allbinary\data\generator\UniqueIdGenerator {
    public $IDFILE = null;
    public static $jci_QuoteRequestIdGenerator = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequestIdGenerator) {
            return;
        }
        self::$jci_QuoteRequestIdGenerator = true;
    }

    public function initFields_QuoteRequestIdGenerator() {
        $this->IDFILE = 'quoterequestId';
        return $this;
    }
    public function jinit_QuoteRequestIdGenerator_0() {
        $this->jinit_UniqueIdGenerator_0();
        $this->initFields_QuoteRequestIdGenerator();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH);
        $stringBuffer->append_1($this->IDFILE);
        $stringBuffer->append_1(\org\allbinary\data\generator\UniqueIdGenerator::$EXT);
        parent::setFile_2($stringBuffer->toString_0(), $this->IDFILE);
        return $this;
    }
}

\org\allbinary\data\generator\QuoteRequestIdGenerator::jclinit();

