<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\graphics\hud;

class BasicHud extends \java\lang\Object_ implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $canvasStrings = null;
    public $basicSetColorUtil = null;
    public $displayInfo = null;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $location = 0;
    public $direction = 0;
    public $bufferZone = 0;
    public $bufferZoneY = 0;
    public $hudGraphicsPosition = null;
    public $x = 0;
    public $y = 0;
    public $basicColor = null;
    public $color = 0;
    public $updateMaxWidth = 0;
    public $updateMaxHeight = 0;
    public $offsetY = 0;
    public static $jci_BasicHud = false;

    public static function jclinit() {
        if (self::$jci_BasicHud) {
            return;
        }
        self::$jci_BasicHud = true;
    }

    public function initFields_BasicHud() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->hudGraphicsPosition = \org\allbinary\game\graphics\hud\HudGraphicsPosition::$NULL_HUD_GRAPHICS_POSITION;
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK;
        return $this;
    }
    public function jinit_BasicHud_4($location, $direction, $bufferZone, $basicColor) {
        $this->jinit_Object_0();
        $this->initFields_BasicHud();
        $this->setLocation_1($location);
        $this->setDirection_1($direction);
        $this->setBufferZone_1($bufferZone);
        $this->onDisplayChangeEvent_1(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->displayChangeEvent);
        $this->setBasicColorP_1($basicColor);
        $this->color = $basicColor->intValue_0();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        try {
            $this->hudGraphicsPosition = $this->getHudGraphicsPositionWH_4($this->displayInfo->getLastWidth_0(), $this->displayInfo->getLastHeight_0(), $this->updateMaxWidth, $this->updateMaxHeight);
            $this->x = $this->hudGraphicsPosition->getPoint_0()->getX_0();
            $this->setY_1($this->hudGraphicsPosition->getPoint_0()->getY_0());
        } catch (\Throwable $jxN71441) {
            $jcN71441 = \JR::caught($jxN71441);
            if (($jcN71441 instanceof \java\lang\Exception)) {
                $e = $jcN71441;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $this->canvasStrings->ON_DISPLAY_CHANGE_EVENT, $e);
            } else {
                throw $jxN71441;
            }
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function getLocation_0() {
        return $this->location;
    }
    public function getDirection_0() {
        return $this->direction;
    }
    public function getHudGraphicsPositionWH_4($width, $height, $maxWidth, $maxHeight) {
        $x = 0;
        $y = 0;
        $anchor = 0;
        $basicHudFactory = \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0();
        if (($basicHudFactory->BOTTOMLEFT == $this->getLocation_0())) {
            $x = \JR::i32($this->bufferZone + 2);
            $y = \JR::i32(\JR::i32($height - $maxHeight) - $this->bufferZone);
            $anchor = \JR::bitop('BINARY_AND', \javax\microedition\lcdui\Graphics::$BOTTOM, \javax\microedition\lcdui\Graphics::$LEFT);
        } else if (($basicHudFactory->BOTTOMRIGHT == $this->getLocation_0())) {
            $x = \JR::i32($width - $maxWidth);
            $y = \JR::i32(\JR::i32($height - $maxHeight) - $this->bufferZone);
            $anchor = \JR::bitop('BINARY_AND', \javax\microedition\lcdui\Graphics::$BOTTOM, \javax\microedition\lcdui\Graphics::$RIGHT);
        } else if (($basicHudFactory->TOPLEFT == $this->getLocation_0())) {
            $x = \JR::i32($this->bufferZone + 2);
            $y = $this->bufferZoneY;
            $anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        } else if (($basicHudFactory->TOPRIGHT == $this->getLocation_0())) {
            $x = \JR::i32($width - $maxWidth);
            $y = $this->bufferZoneY;
            $anchor = \JR::bitop('BINARY_AND', \javax\microedition\lcdui\Graphics::$TOP, \javax\microedition\lcdui\Graphics::$RIGHT);
        } else if (($basicHudFactory->TOPCENTER == $this->getLocation_0())) {
            $x = (\JR::idiv((\JR::i32($width - $maxWidth)), 2));
            $y = $this->bufferZoneY;
            $anchor = (\javax\microedition\lcdui\Graphics::$TOP & \javax\microedition\lcdui\Graphics::$HCENTER);
        } else if (($basicHudFactory->BOTTOMCENTER == $this->getLocation_0())) {
            $x = (\JR::idiv((\JR::i32($width - $maxWidth)), 2));
            $y = \JR::i32(\JR::i32($height - $maxHeight) - $this->bufferZone);
            $anchor = (\javax\microedition\lcdui\Graphics::$BOTTOM & \javax\microedition\lcdui\Graphics::$HCENTER);
        } else if (($basicHudFactory->ABSOLUTE == $this->getLocation_0())) {
            $x = $maxHeight;
            $y = $maxWidth;
            $anchor = 0;
        }
        return (new \org\allbinary\game\graphics\hud\HudGraphicsPosition())->jinit_HudGraphicsPosition_2($this->getPoint_2($x, $y), $anchor);
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function getPoint_2($x, $y) {
        return \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($x, $y);
    }
    public function getBufferZone_0() {
        return $this->bufferZone;
    }
    public function setBufferZone_1($bufferZone) {
        $this->bufferZone = $bufferZone;
        if (\org\allbinary\J2MEUtil::isHTML_0()) {
            $this->bufferZoneY = $this->bufferZone;
        } else {
            $this->bufferZoneY = \JR::i32($this->bufferZone + 5);
        }
    }
    public function setLocation_1($location) {
        $this->location = $location;
    }
    public function setDirection_1($direction) {
        $this->direction = $direction;
    }
    public function getHudGraphicsPosition_0() {
        return $this->hudGraphicsPosition;
    }
    public function getColor_0() {
        return $this->color;
    }
    public function getX_0() {
        return $this->x;
    }
    public function setX_1($x) {
        $this->x = $x;
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function setY_1($y) {
        $this->y = $y;
    }
    public function getY_0() {
        return $this->y;
    }
    public function paintSSO_4($graphics, $string, $string2, $offset) {
        $this->myFontProcessor->process_1($graphics);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->getBasicColorP_0());
        $graphics->drawString_4($string, $this->x, $this->getY_0(), $this->hudGraphicsPosition->getAnchor_0());
        $graphics->drawString_4($string2, \JR::i32($this->x + $offset), $this->getY_0(), $this->hudGraphicsPosition->getAnchor_0());
    }
    public function paintSSOO_5($graphics, $string, $string2, $offset, $offset2) {
        $this->myFontProcessor->process_1($graphics);
        $graphics->setColor_1($this->getColor_0());
        $graphics->drawString_4($string, \JR::i32($this->x + $offset), $this->getY_0(), $this->hudGraphicsPosition->getAnchor_0());
        $graphics->drawString_4($string2, \JR::i32($this->x + $offset2), $this->getY_0(), $this->hudGraphicsPosition->getAnchor_0());
    }
    public function paintDXY_9($graphics, $charArray, $offset, $len, $charArray2, $offset2, $len2, $xOffset, $xOffset2) {
        $this->myFontProcessor->process_1($graphics);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->getBasicColorP_0());
        $y = $this->getY_0();
        $graphics->drawChars_6($charArray, $offset, $len, \JR::i32($this->x + $xOffset), $y, $this->hudGraphicsPosition->getAnchor_0());
        $graphics->drawChars_6($charArray2, $offset2, $len2, \JR::i32($this->x + $xOffset2), $y, $this->hudGraphicsPosition->getAnchor_0());
    }
    public function paintDX_8($graphics, $charArray, $offset, $len, $charArray2, $offset2, $len2, $xOffset) {
        $this->myFontProcessor->process_1($graphics);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->getBasicColorP_0());
        $y = $this->getY_0();
        $graphics->drawChars_6($charArray, $offset, $len, $this->x, $y, $this->hudGraphicsPosition->getAnchor_0());
        $graphics->drawChars_6($charArray2, $offset2, $len2, \JR::i32($this->x + $xOffset), $y, $this->hudGraphicsPosition->getAnchor_0());
    }
    public function paintOffsetAndLength_4($graphics, $charArray, $offset, $len) {
        $this->myFontProcessor->process_1($graphics);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->getBasicColorP_0());
        $y = $this->getY_0();
        $graphics->drawChars_6($charArray, $offset, $len, $this->x, $y, $this->hudGraphicsPosition->getAnchor_0());
    }
    public function paintString_2($graphics, $string) {
        $this->myFontProcessor->process_1($graphics);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->getBasicColorP_0());
        $y = \JR::i32($this->getY_0() + $this->offsetY);
        $graphics->drawString_4($string, $this->x, $y, $this->hudGraphicsPosition->getAnchor_0());
    }
}

\org\allbinary\game\graphics\hud\BasicHud::jclinit();

