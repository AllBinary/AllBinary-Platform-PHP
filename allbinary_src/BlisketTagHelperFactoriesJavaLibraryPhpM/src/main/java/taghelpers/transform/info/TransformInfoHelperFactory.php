<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_TransformInfoHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHelperFactory) {
            return;
        }
        self::$jci_TransformInfoHelperFactory = true;
    }

    public function initFields_TransformInfoHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_TransformInfoHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\transform\info\TransformInfoHelper())->jinit_TransformInfoHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68574) {
            $jcN68574 = \JR::caught($jxN68574);
            if (($jcN68574 instanceof \java\lang\Exception)) {
                $e = $jcN68574;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68574;
            }
        }
    }
}

\taghelpers\transform\info\TransformInfoHelperFactory::jclinit();

