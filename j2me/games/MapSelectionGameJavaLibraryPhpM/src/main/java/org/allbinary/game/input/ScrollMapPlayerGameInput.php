<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class ScrollMapPlayerGameInput extends \org\allbinary\game\input\PlayerGameInput {
    public $inputProcessorArray = null;
    public $border = 0;
    public $inputList = null;
    public $isSingleKeyProcessing = false;
    public $geographicMapInterface = null;
    public $maxBottom = 0;
    public $maxRight = 0;
    public $scrollMapEvent = null;
    public static $jci_ScrollMapPlayerGameInput = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapPlayerGameInput) {
            return;
        }
        self::$jci_ScrollMapPlayerGameInput = true;
    }

    public function initFields_ScrollMapPlayerGameInput() {
        $this->inputProcessorArray = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        $this->border = 150;
        $this->isSingleKeyProcessing = (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_REPEAT_PRESS) || \org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_PRESS));
        $this->scrollMapEvent = (new \org\allbinary\layer\event\ScrollMapEvent())->jinit_ScrollMapEvent_1($this);
        return $this;
    }
    public function jinit_ScrollMapPlayerGameInput_3($geographicMapInterface, $list, $playerInputId) {
        $this->jinit_PlayerGameInput_3($list, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), $playerInputId);
        $this->initFields_ScrollMapPlayerGameInput();
        $this->initInputProcessors_0();
        $this->geographicMapInterface = $geographicMapInterface;
        $this->inputList = $list;
        $this->init_0();
        return $this;
    }
    public function move_2($dx, $dy) {
        $terrainTiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $terrainTiledLayer->moveDXY_2(\JR::i32(-$dx), \JR::i32(-$dy));
        $this->scrollMapEvent->setDxDy_2(\JR::i32(-$dx), \JR::i32(-$dy));
        \org\allbinary\layer\event\ScrollMapEventHandler::getInstance_0()->fireEvent_1($this->scrollMapEvent);
    }
    public function init_0() {
        $this->maxBottom = $this->getSpecialHeight_0();
        $this->maxRight = $this->getSpecialWidth_0();
    }
    public function scrollMiddleX_0() {
        $terrainTiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->move_2(\JR::i32(-$terrainTiledLayer->getXP_0()), 0);
        if (($terrainTiledLayer->getWidth_0() < $displayInfo->getLastWidth_0())) {
            $diffX = (\JR::shr((\JR::i32($displayInfo->getLastWidth_0() - $terrainTiledLayer->getWidth_0())), 1));
            $this->move_2(\JR::i32(-$diffX), 0);
        } else {
            $diffX = (\JR::shr((\JR::i32($terrainTiledLayer->getWidth_0() - $displayInfo->getLastWidth_0())), 1));
            $this->move_2($diffX, 0);
        }
    }
    public function scrollY_1($anchor) {
        $terrainTiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($anchor == \javax\microedition\lcdui\Graphics::$TOP)) {
            $this->logUtil->putF_3('Top', $this, 'scrollY');
        } else if (($anchor == \javax\microedition\lcdui\Graphics::$BOTTOM)) {
            $this->logUtil->putF_3('Bottom', $this, 'scrollY');
            $diffY = (\JR::i32($terrainTiledLayer->getHeight_0() - $displayInfo->getLastHeight_0()));
            $this->move_2(0, $diffY);
        } else if (($anchor == \javax\microedition\lcdui\Graphics::$VCENTER)) {
            $this->logUtil->putF_3('Center', $this, 'scrollY');
            $diffY = \JR::idiv((\JR::i32($terrainTiledLayer->getHeight_0() - $displayInfo->getLastHeight_0())), 2);
            $this->move_2(0, $diffY);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such Anchor Supported'));
        }
    }
    public function up_0() {
        $y = \JR::i32($this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0() - 10);
        if ($this->keepOnMapMinY_1($y)) {
            $this->move_2(0, -10);
        }
    }
    public function down_0() {
        $y = \JR::i32(\JR::i32(-$this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0()) + 10);
        if ($this->keepOnMapMaxY_1($y)) {
            $this->move_2(0, 10);
        }
    }
    public function right_0() {
        $x = \JR::i32($this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0() + 10);
        if ($this->keepOnMapMinX_1($x)) {
            $this->move_2(10, 0);
        }
    }
    public function left_0() {
        $x = \JR::i32(\JR::i32(-$this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0()) - 10);
        if ($this->keepOnMapMaxX_1($x)) {
            $this->move_2(-10, 0);
        }
    }
    public function initInputProcessors_0() {
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$UP] = (new \org\allbinary\game\input\ScrollMapUpGameInputProcessor())->jinit_ScrollMapUpGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$DOWN] = (new \org\allbinary\game\input\ScrollMapDownGameInputProcessor())->jinit_ScrollMapDownGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM9] = (new \org\allbinary\game\input\ScrollMapRightGameInputProcessor())->jinit_ScrollMapRightGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM7] = (new \org\allbinary\game\input\ScrollMapLeftGameInputProcessor())->jinit_ScrollMapLeftGameInputProcessor_1($this);
        \org\allbinary\game\input\GameInputProcessorUtil::init_1($this->inputProcessorArray);
    }
    public function processInputKey_1($key) {
        $this->inputProcessorArray[$key]->processEvent_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0(), \org\allbinary\game\input\event\GameKeyEvent::$NONE);
    }
    public function processInput_1($layerManager) {
        try {
            $size = $this->inputList->size_0();
            $key = 0;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $gameKeyEvent = $this->inputList->get_1($index);
                $key = $gameKeyEvent->getKey_0();
                $this->processInputKey_1($key);
            }
            if ($this->isSingleKeyProcessing) {
                $this->clear_0();
            } else {
                $this->update_0();
            }
        } catch (\Throwable $jxN81875) {
            $jcN81875 = \JR::caught($jxN81875);
            if (($jcN81875 instanceof \java\lang\Exception)) {
                $e = $jcN81875;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->PROCESS_INPUT, $e);
            } else {
                throw $jxN81875;
            }
        }
    }
    public function getSpecialHeight_0() {
        $terrainTiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($terrainTiledLayer->getHeight_0() > $displayInfo->getLastHeight_0())) {
            return \JR::i32($terrainTiledLayer->getHeight_0() - $displayInfo->getLastHeight_0());
        } else {
            return \JR::i32(\JR::i32($displayInfo->getLastHeight_0() - $terrainTiledLayer->getHeight_0()) + $terrainTiledLayer->getCellHeight_0());
        }
    }
    public function getSpecialWidth_0() {
        $terrainTiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($terrainTiledLayer->getWidth_0() > $displayInfo->getLastWidth_0())) {
            return \JR::i32($terrainTiledLayer->getWidth_0() - $displayInfo->getLastWidth_0());
        } else {
            return \JR::i32(\JR::i32($displayInfo->getLastWidth_0() - $terrainTiledLayer->getWidth_0()) + $terrainTiledLayer->getCellWidth_0());
        }
    }
    public function keepOnMapMaxY_1($newY) {
        $y = $this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0();
        if (($y > \JR::i32($this->maxBottom + $this->border))) {
            return false;
        } else {
            return true;
        }
    }
    public function keepOnMapMinY_1($newY) {
        $y = $this->geographicMapInterface->getAllBinaryTiledLayer_0()->getYP_0();
        if (($y < \JR::i32(-$this->border))) {
            return false;
        } else {
            return true;
        }
    }
    public function keepOnMapMaxX_1($newX) {
        $x = $this->geographicMapInterface->getAllBinaryTiledLayer_0()->getXP_0();
        if (($x < \JR::i32(\JR::i32(-$this->maxRight) - $this->border))) {
            return false;
        } else {
            return true;
        }
    }
    public function keepOnMapMinX_1($newX) {
        $x = $this->geographicMapInterface->getAllBinaryTiledLayer_0()->getXP_0();
        if (($x > $this->border)) {
            return false;
        } else {
            return true;
        }
    }
}

\org\allbinary\game\input\ScrollMapPlayerGameInput::jclinit();

