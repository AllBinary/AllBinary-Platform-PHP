<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class AllBinaryLayer extends \org\allbinary\layer\Layer implements \org\allbinary\layer\LayerInterface {
    public $viewPositionEvent = null;
    public $halfWidth = 0;
    public $halfHeight = 0;
    public $name = null;
    public $viewPosition = null;
    public static $jci_AllBinaryLayer = false;
    public static $NULL_ALLBINARY_LAYER = null;
    public static $TYPE = 'Type: ';

    public static function jclinit() {
        if (self::$jci_AllBinaryLayer) {
            return;
        }
        self::$jci_AllBinaryLayer = true;
        self::$NULL_ALLBINARY_LAYER = (new \org\allbinary\layer\AllBinaryLayer())->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\RectangleFactory::$SINGLETON, \org\allbinary\view\ViewPositionBase::$NULL_VIEW_POSITION);
    }

    public function initFields_AllBinaryLayer() {
        $this->viewPositionEvent = (new \org\allbinary\view\event\ViewPositionEvent())->jinit_ViewPositionEvent_1($this);
        $this->viewPosition = \org\allbinary\view\ViewPositionBase::$NULL_VIEW_POSITION;
        return $this;
    }
    public function jinit_AllBinaryLayer_3($name, $rectangle, $viewPosition) {
        $this->jinit_Layer_2($rectangle->getWidth_0(), $rectangle->getHeight_0());
        $this->initFields_AllBinaryLayer();
        $localName = null;
        $localName = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($name)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COLON)->append_1(\java\lang\Integer::toHexString_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this)))->toString_0();
        $this->name = $localName;
        $point = $rectangle->getPoint_0();
        $this->setPosition_3($point->getX_0(), $point->getY_0(), $point->getZ_0());
        $this->setHalfWidth_1((\JR::shr($this->getWidth_0(), 1)));
        $this->setHalfHeight_1((\JR::shr($this->getHeight_0(), 1)));
        $this->viewPosition = $viewPosition;
        $this->viewPosition->setAllbinaryLayer_1($this);
        return $this;
    }
    public function setPosition_3($x, $y, $z) {
        parent::setPosition_3($x, $y, $z);
    }
    public function moveDXYZ_3($dx, $dy, $dz) {
        parent::moveDXYZ_3($dx, $dy, $dz);
    }
    public function getXP_0() {
        return parent::getXP_0();
    }
    public function getYP_0() {
        return parent::getYP_0();
    }
    public function getZP_0() {
        return parent::getZP_0();
    }
    public function getWidth_0() {
        return parent::getWidth_0();
    }
    public function getHeight_0() {
        return parent::getHeight_0();
    }
    public function setVisible_1($visible) {
        parent::setVisible_1($visible);
    }
    public function isVisible_0() {
        return parent::isVisible_0();
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
    }
    public function onChangeEvent_1($layerManagerEvent) {
    }
    public function paintThreed_1($graphics) {
    }
    public function release_0() {
    }
    public function getX2_0() {
        return \JR::i32($this->getXP_0() + $this->getWidth_0());
    }
    public function getY2_0() {
        return \JR::i32($this->getYP_0() + $this->getHeight_0());
    }
    public function getZ2_0() {
        return \JR::i32((\JR::ladd($this->getZP_0(), $this->getDepth_0())));
    }
    public function getName_0() {
        return $this->name;
    }
    public function setHalfWidth_1($halfWidth) {
        $this->halfWidth = $halfWidth;
    }
    public function getHalfWidth_0() {
        return $this->halfWidth;
    }
    public function setHalfHeight_1($halfHeight) {
        $this->halfHeight = $halfHeight;
    }
    public function getHalfHeight_0() {
        return $this->halfHeight;
    }
    public function getHalfDepth_0() {
        return \JR::idiv(\JR::i32($this->getDepth_0()), 2);
    }
    public function getViewPosition_0() {
        return $this->viewPosition;
    }
    public function setViewPosition_1($viewPosition) {
        $this->viewPosition = $viewPosition;
    }
    public function getGroupInterface_0() {
        return \org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY;
    }
    public function implmentsTickableInterface_0() {
        return false;
    }
    public function implmentsGameInputInterface_0() {
        return false;
    }
    public function implmentsArtificialIntelligenceCompositeInterface_0() {
        return false;
    }
    public function implmentsCollidableInterface_0() {
        return false;
    }
    public function implementsThreedInterface_0() {
        return \org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0();
    }
    public function getType_0() {
        return -1;
    }
    public function getMultiPlayerType_0() {
        return -1;
    }
    public function toStringAppend_1($stringBuffer) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer->append_1($this->getName_0());
        $stringBuffer->append_1($commonSeps->COLON);
        $stringBuffer->append_1(self::$TYPE);
        $stringBuffer->appendint_1($this->getType_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->X_LABEL);
        $stringBuffer->appendint_1($this->getXP_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Y_LABEL);
        $stringBuffer->appendint_1($this->getYP_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Z_LABEL);
        $stringBuffer->appendint_1($this->getZP_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->getWidth_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->getHeight_0());
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->toStringAppend_1($stringBuffer);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\layer\AllBinaryLayer::jclinit();

