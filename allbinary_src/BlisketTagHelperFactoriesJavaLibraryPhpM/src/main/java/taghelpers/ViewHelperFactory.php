<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ViewHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_ViewHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_ViewHelperFactory) {
            return;
        }
        self::$jci_ViewHelperFactory = true;
    }

    public function initFields_ViewHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ViewHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_ViewHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\ViewHelper())->jinit_ViewHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68954) {
            $jcN68954 = \JR::caught($jxN68954);
            if (($jcN68954 instanceof \java\lang\Exception)) {
                $e = $jcN68954;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68954;
            }
        }
    }
}

\taghelpers\ViewHelperFactory::jclinit();

