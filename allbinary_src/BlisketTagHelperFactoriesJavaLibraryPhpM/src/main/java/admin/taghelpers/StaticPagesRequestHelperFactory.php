<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StaticPagesRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StaticPagesRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StaticPagesRequestHelperFactory) {
            return;
        }
        self::$jci_StaticPagesRequestHelperFactory = true;
    }

    public function initFields_StaticPagesRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StaticPagesRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StaticPagesRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\StaticPagesRequestHelper())->jinit_StaticPagesRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68837) {
            $jcN68837 = \JR::caught($jxN68837);
            if (($jcN68837 instanceof \java\lang\Exception)) {
                $e = $jcN68837;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68837;
            }
        }
    }
}

\admin\taghelpers\StaticPagesRequestHelperFactory::jclinit();

