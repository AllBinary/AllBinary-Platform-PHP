<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicGroupItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_BasicGroupItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsRequestHelperFactory) {
            return;
        }
        self::$jci_BasicGroupItemsRequestHelperFactory = true;
    }

    public function initFields_BasicGroupItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicGroupItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_BasicGroupItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\BasicGroupItemsRequestHelper())->jinit_BasicGroupItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68773) {
            $jcN68773 = \JR::caught($jxN68773);
            if (($jcN68773 instanceof \java\lang\Exception)) {
                $e = $jcN68773;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68773;
            }
        }
    }
}

\admin\taghelpers\BasicGroupItemsRequestHelperFactory::jclinit();

