<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StoreFrontsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontsRequestHelperFactory) {
            return;
        }
        self::$jci_StoreFrontsRequestHelperFactory = true;
    }

    public function initFields_StoreFrontsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StoreFrontsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\StoreFrontsRequestHelper())->jinit_StoreFrontsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69335) {
            $jcN69335 = \JR::caught($jxN69335);
            if (($jcN69335 instanceof \java\lang\Exception)) {
                $e = $jcN69335;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69335;
            }
        }
    }
}

\admin\taghelpers\StoreFrontsRequestHelperFactory::jclinit();

