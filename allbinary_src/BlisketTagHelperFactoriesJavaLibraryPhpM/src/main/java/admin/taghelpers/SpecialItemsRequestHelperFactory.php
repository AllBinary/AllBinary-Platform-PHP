<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class SpecialItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_SpecialItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_SpecialItemsRequestHelperFactory) {
            return;
        }
        self::$jci_SpecialItemsRequestHelperFactory = true;
    }

    public function initFields_SpecialItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_SpecialItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_SpecialItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\SpecialItemsRequestHelper())->jinit_SpecialItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68748) {
            $jcN68748 = \JR::caught($jxN68748);
            if (($jcN68748 instanceof \java\lang\Exception)) {
                $e = $jcN68748;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68748;
            }
        }
    }
}

\admin\taghelpers\SpecialItemsRequestHelperFactory::jclinit();

