<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AdvancedRTSLayerFormFactory extends \org\allbinary\game\input\RTSLayerFormFactory {
    public $logUtil = null;
    public $scrollSelectionForm = null;
    public static $jci_AdvancedRTSLayerFormFactory = false;

    public static function jclinit() {
        if (self::$jci_AdvancedRTSLayerFormFactory) {
            return;
        }
        self::$jci_AdvancedRTSLayerFormFactory = true;
    }

    public function initFields_AdvancedRTSLayerFormFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdvancedRTSLayerFormFactory_2($label, $itemArrayFactoryInterface) {
        $this->jinit_RTSLayerFormFactory_0();
        $this->initFields_AdvancedRTSLayerFormFactory();
        $scrollSelectionForm = \org\allbinary\graphics\form\ScrollSelectionForm::getNullScrollSelectionForm_0();
        try {
            $items = $itemArrayFactoryInterface->getItems_0();
            $scrollSelectionForm = \org\allbinary\game\layer\RTSScrollSelectionFormFactory::getInstance_2($label, $items);
        } catch (\Throwable $jxN80247) {
            $jcN80247 = \JR::caught($jxN80247);
            if (($jcN80247 instanceof \java\lang\Exception)) {
                $e = $jcN80247;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN80247;
            }
        }
        $this->scrollSelectionForm = $scrollSelectionForm;
        return $this;
    }
    public function getInstance_1($rtsLayer) {
        return $this->scrollSelectionForm;
    }
}

\org\allbinary\game\layer\AdvancedRTSLayerFormFactory::jclinit();

