<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_CustomItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_CustomItemsRequestHelperFactory) {
            return;
        }
        self::$jci_CustomItemsRequestHelperFactory = true;
    }

    public function initFields_CustomItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CustomItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_CustomItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\CustomItemsRequestHelper())->jinit_CustomItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68733) {
            $jcN68733 = \JR::caught($jxN68733);
            if (($jcN68733 instanceof \java\lang\Exception)) {
                $e = $jcN68733;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68733;
            }
        }
    }
}

\admin\taghelpers\CustomItemsRequestHelperFactory::jclinit();

