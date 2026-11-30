<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\generator;

class IdGeneratorEntityFactory extends \java\lang\Object_ {
    public static $jci_IdGeneratorEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_IdGeneratorEntityFactory) {
            return;
        }
        self::$jci_IdGeneratorEntityFactory = true;
    }

    public function initFields_IdGeneratorEntityFactory() {
        return $this;
    }
    public function jinit_IdGeneratorEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_IdGeneratorEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        try {
            return (new \org\allbinary\data\tables\generator\IdGeneratorEntity())->jinit_IdGeneratorEntity_0();
        } catch (\Throwable $jxN70357) {
            $jcN70357 = \JR::caught($jxN70357);
            if (($jcN70357 instanceof \java\lang\Exception)) {
                $e = $jcN70357;
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, 'ServerLicenseRequestEntityFactory', $commonStrings->GET_INSTANCE, $e);
            return null;
            } else {
                throw $jxN70357;
            }
        }
    }
}

\org\allbinary\data\tables\generator\IdGeneratorEntityFactory::jclinit();

