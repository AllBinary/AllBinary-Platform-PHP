<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\resources;

class BasicGameResources extends \java\lang\Object_ {
    public $logUtil = null;
    public $RESOURCE = null;
    public $RESOURCE_DESTROY = null;
    public static $jci_BasicGameResources = false;
    public static $stringBuffer = null;

    public static function jclinit() {
        if (self::$jci_BasicGameResources) {
            return;
        }
        self::$jci_BasicGameResources = true;
        self::$stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
    }

    public function initFields_BasicGameResources() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->RESOURCE = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->RESOURCE_DESTROY = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_BasicGameResources_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGameResources();
        return $this;
    }
    public function init_2($ROOT, $SIZE) {
        try {
            $scale = \JV::intValue_0(\org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->SCALE->getValue_0());
            if ((($scale > 1) && (\JR::i32($scale - 1) < \count($SIZE)))) {
                $this->append_2($ROOT, $SIZE[\JR::i32($scale - 1)]);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Invalid Value: ')->appendint_1($scale)->toString_0()));
            }
        } catch (\Throwable $jxN68065) {
            $jcN68065 = \JR::caught($jxN68065);
            if (($jcN68065 instanceof \java\lang\Exception)) {
                $e = $jcN68065;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->INIT, $e);
            } else {
                throw $jxN68065;
            }
        }
    }
    public function append_2($ROOT, $sizeString) {
        $DESTROY = '_destroy';
        $string = $this->getString_0();
        self::$stringBuffer->delete_2(0, \JV::length_0(self::$stringBuffer));
        self::$stringBuffer->append_1($ROOT);
        self::$stringBuffer->append_1($string);
        self::$stringBuffer->append_1($sizeString);
        $this->RESOURCE = \JV::toString_0(self::$stringBuffer);
        self::$stringBuffer->delete_2(0, \JV::length_0(self::$stringBuffer));
        self::$stringBuffer->append_1($ROOT);
        self::$stringBuffer->append_1($DESTROY);
        self::$stringBuffer->append_1($string);
        self::$stringBuffer->append_1($sizeString);
        $this->RESOURCE_DESTROY = \JV::toString_0(self::$stringBuffer);
    }
    public function getString_0() {
        return \org\allbinary\game\layer\resources\GameGraphicsResourceUtil::getInstance_0()->getName_0();
    }
}

\org\allbinary\game\layer\resources\BasicGameResources::jclinit();

