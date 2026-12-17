<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class SpecialItemsHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_SpecialItemsHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_SpecialItemsHelperFactory) {
            return;
        }
        self::$jci_SpecialItemsHelperFactory = true;
    }

    public function initFields_SpecialItemsHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_SpecialItemsHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_SpecialItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\SpecialItemsHelper())->jinit_SpecialItemsHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68575) {
            $jcN68575 = \JR::caught($jxN68575);
            if (($jcN68575 instanceof \java\lang\Exception)) {
                $e = $jcN68575;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68575;
            }
        }
    }
}

\admin\taghelpers\SpecialItemsHelperFactory::jclinit();

