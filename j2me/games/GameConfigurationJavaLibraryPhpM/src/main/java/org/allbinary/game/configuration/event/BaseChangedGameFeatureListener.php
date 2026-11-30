<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\event;

class BaseChangedGameFeatureListener extends \java\lang\Object_ implements \org\allbinary\game\configuration\event\GameFeatureListenerInterface {
    public $logUtil = null;
    public $gameFeatureUtil = null;
    public $list = null;
    public $changed = false;
    public static $jci_BaseChangedGameFeatureListener = false;

    public static function jclinit() {
        if (self::$jci_BaseChangedGameFeatureListener) {
            return;
        }
        self::$jci_BaseChangedGameFeatureListener = true;
    }

    public function initFields_BaseChangedGameFeatureListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameFeatureUtil = \org\allbinary\game\configuration\feature\GameFeatureUtil::getInstance_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->changed = true;
        return $this;
    }

    public function jinit_BaseChangedGameFeatureListener_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseChangedGameFeatureListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED, $this);
    }
    public function onGameFeatureChange_1($gameFeatureEvent) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameFeatureUtil->GAME_FEATURE_CHANGED)->append_1($gameFeatureEvent->getWhatChanged_0())->toString_0(), $this, $this->gameFeatureUtil->ON_GAME_FEATURE_CHANGE);
        $this->list->add_1($gameFeatureEvent->getGameOption_0());
        $this->setChanged_1(true);
    }
    public function add_1($gameFeature) {
        $this->list->add_1($gameFeature);
    }
    public function remove_1($gameFeature) {
        $this->list->remove_1($gameFeature);
    }
    public function setChanged_1($initialized) {
        $this->changed = $initialized;
        if ((!$this->isChanged_0())) {
            $this->list->clear_0();
        }
    }
    public function isChangedFeature_1($gameFeature) {
        $isChanged = $this->list->contains_1($gameFeature);
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('GameFeature: ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($gameFeature));
        $stringBuffer->append_1(' isFeature: ');
        $stringBuffer->appendboolean_1(\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1($gameFeature));
        $stringBuffer->append_1(' isChanged: ');
        $stringBuffer->appendboolean_1($isChanged);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'isChanged');
        return $isChanged;
    }
    public function isChanged_0() {
        return $this->changed;
    }
}

\org\allbinary\game\configuration\event\BaseChangedGameFeatureListener::jclinit();

