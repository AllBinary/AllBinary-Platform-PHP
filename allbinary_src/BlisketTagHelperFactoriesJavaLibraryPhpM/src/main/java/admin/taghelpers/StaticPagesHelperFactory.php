<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StaticPagesHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StaticPagesHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StaticPagesHelperFactory) {
            return;
        }
        self::$jci_StaticPagesHelperFactory = true;
    }

    public function initFields_StaticPagesHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StaticPagesHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StaticPagesHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\StaticPagesHelper())->jinit_StaticPagesHelper_2($hashMap, $pageContext);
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

\admin\taghelpers\StaticPagesHelperFactory::jclinit();

