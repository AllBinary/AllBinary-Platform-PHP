<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class CustomTextBoxIndexedAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\game\input\event\RawKeyEventListener, \org\allbinary\graphics\font\UpdateMyFontInterface, \org\allbinary\animation\text\TextInterface {
    public $customTextBox = null;
    public $lastText = null;
    public $hasChanged = false;
    public $textChangeListener = null;
    public static $jci_CustomTextBoxIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_CustomTextBoxIndexedAnimation) {
            return;
        }
        self::$jci_CustomTextBoxIndexedAnimation = true;
    }

    public function initFields_CustomTextBoxIndexedAnimation() {
        $this->lastText = \org\allbinary\logic\string\StringUtil::getInstance_0()->INIT_STRING;
        $this->hasChanged = true;
        $this->textChangeListener = \org\allbinary\animation\text\TextChangeListener::getInstance_0();
        return $this;
    }
    public function jinit_CustomTextBoxIndexedAnimation_1($customTextBox) {
        $this->jinit_IndexedAnimation_1(\org\allbinary\animation\AnimationBehavior::getInstance_0());
        $this->initFields_CustomTextBoxIndexedAnimation();
        $this->customTextBox = $customTextBox;
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $this->customTextBox->getTextFieldItem_0()->setForegroundBasicColorP_1($basicColor);
    }
    public function setBackgroundBasicColorP_1($basicColor) {
        $this->customTextBox->getTextFieldItem_0()->setBackgroundBasicColorP_1($basicColor);
    }
    public function setTextWithOnMeasure_2($text, $textChangeListener) {
        $this->setText_1($text);
        $this->textChangeListener = $textChangeListener;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->textChangeListener->onMeasure_0();
        $this->textChangeListener = \org\allbinary\animation\text\TextChangeListener::getInstance_0();
    }
    public function setText_1($text) {
        if (($this->lastText !== $text)) {
            $this->hasChanged = true;
            $this->lastText = $text;
            $this->customTextBox->getTextFieldItem_0()->setString_1($text);
        }
    }
    public function getText_0() {
        return $this->customTextBox->getTextFieldItem_0()->getString_0();
    }
    public function onEventRaw_3($keyCode, $deviceId, $repeated) {
        $this->customTextBox->onEventRaw_3($keyCode, $deviceId, $repeated);
    }
    public function getFontHeight_0() {
        return $this->customTextBox->getTextFieldItem_0()->getFontHeight_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->customTextBox->paintXY_3($graphics, $x, $y);
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
    }
    public function getWidth_0() {
        return parent::getWidth_0();
    }
}

\org\allbinary\animation\text\CustomTextBoxIndexedAnimation::jclinit();

