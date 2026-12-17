<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ValidatedViewHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_ValidatedViewHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_ValidatedViewHelperFactory) {
            return;
        }
        self::$jci_ValidatedViewHelperFactory = true;
    }

    public function initFields_ValidatedViewHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ValidatedViewHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_ValidatedViewHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\ValidationViewHelper())->jinit_ValidationViewHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69222) {
            $jcN69222 = \JR::caught($jxN69222);
            if (($jcN69222 instanceof \java\lang\Exception)) {
                $e = $jcN69222;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69222;
            }
        }
    }
}

\taghelpers\ValidatedViewHelperFactory::jclinit();

