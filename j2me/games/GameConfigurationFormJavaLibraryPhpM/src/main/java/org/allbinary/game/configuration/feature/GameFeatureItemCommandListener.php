<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeatureItemCommandListener extends \java\lang\Object_ implements \javax\microedition\lcdui\ItemCommandListener {
    public $logUtil = null;
    public $gameOptionsForm = null;
    public static $jci_GameFeatureItemCommandListener = false;

    public static function jclinit() {
        if (self::$jci_GameFeatureItemCommandListener) {
            return;
        }
        self::$jci_GameFeatureItemCommandListener = true;
    }

    public function initFields_GameFeatureItemCommandListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GameFeatureItemCommandListener_1($gameOptionsForm) {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureItemCommandListener();
        $this->gameOptionsForm = $gameOptionsForm;
        return $this;
    }
    public function commandAction_2($command, $item) {
        try {
            $itemLabel = $item->getLabel_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->ITEM_LABEL)->append_1($itemLabel)->toString_0(), $this, \org\allbinary\midlet\MidletStrings::getInstance_0()->COMMAND_ACTION);
            if (($item instanceof \org\allbinary\game\configuration\GameConfigurationGauge)) {
                \org\allbinary\game\configuration\GameConfigurationUtil::getInstance_0()->change_2($this->gameOptionsForm, $item);
            }
        } catch (\Throwable $jxN76949) {
            $jcN76949 = \JR::caught($jxN76949);
            if (($jcN76949 instanceof \java\lang\Exception)) {
                $e = $jcN76949;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, \org\allbinary\midlet\MidletStrings::getInstance_0()->COMMAND_ACTION, $e);
            } else {
                throw $jxN76949;
            }
        }
    }
}

\org\allbinary\game\configuration\feature\GameFeatureItemCommandListener::jclinit();

