<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBarThreedAnimation extends \org\allbinary\game\health\HealthBarAnimation {
    public $rectangle = null;
    public $basicColorFactory = null;
    public $object3dProcessor = null;
    public static $jci_HealthBarThreedAnimation = false;

    public static function jclinit() {
        if (self::$jci_HealthBarThreedAnimation) {
            return;
        }
        self::$jci_HealthBarThreedAnimation = true;
    }

    public function initFields_HealthBarThreedAnimation() {
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->object3dProcessor = \org\allbinary\graphics\threed\min3d\renderer\Object3dProcessorUtil::getInstance_0()->getInstanceObject3dProcessor_0();
        return $this;
    }
    public function jinit_HealthBarThreedAnimation_2($layerInterface, $location) {
        $this->jinit_HealthBarAnimation_2($layerInterface, $location);
        $this->initFields_HealthBarThreedAnimation();
        $this->basicColor = $this->basicColorFactory->GREEN;
        $this->colorP = \JV::intValue_0($this->basicColor);
        $this->rectangle = (new \min3d\objectPrimitives\Rectangle())->jinit_Rectangle_5(0, 0, 1, 1, $this->basicColor);
        $this->rectangle->setDoubleSidedEnabled_1(true);
        $this->rectangle->setNormalsEnabled_1(false);
        $this->rectangle->setTexturesEnabled_1(false);
        return $this;
    }
    public function updateColor_0() {
        $colorBufferList = $this->rectangle->getVertices_0()->getColor4BufferList_0();
        $size = $colorBufferList->size_0();
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $colorBufferList->set_2($index, $this->basicColor);
        }
    }
    public function updateSize_0() {
        $number3dBufferList = $this->rectangle->getVertices_0()->getPointsOnFacesNumber3dBufferList_0();
        $width = $this->x2;
        $height = \JR::arith('MULTIPLY', $this->thickness, 2);
        $segsH = 1;
        $segsW = 1;
        $row = 0;
        $col = 0;
        $w = \JR::f32(\JR::idiv($width, $segsW));
        $h = \JR::f32(\JR::idiv($height, $segsH));
        $width5 = \JR::f32(\JR::ddiv(\JR::f32($width), \JR::f32(2.0)));
        $height5 = \JR::f32(\JR::ddiv(\JR::f32($height), \JR::f32(2.0)));
        $index = 0;
        $row = 0;
        for (; ($row <= $segsH); $row = \JR::i32($row + 1)) {
            $col = 0;
            for (; ($col <= $segsW); $col = \JR::i32($col + 1)) {
                $number3dBufferList->set_4(\JR::postInc($index, +1, 'INT'), \JR::f32(\JR::f32(\JR::f32($col) * $w) - $width5), \JR::f32(\JR::f32(\JR::f32($row) * $h) - $height5), \JR::f32(0.0));
            }
        }
    }
    public function onHealthChange_1($newX2) {
        parent::onHealthChange_1($newX2);
        $this->updateColor_0();
        $this->updateSize_0();
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $openGLESGraphics = $graphics;
        $gl = $openGLESGraphics->getGl10_0();
        $viewPosition = $this->allbinaryLayer->getViewPosition_0();
        $positionNumber3d = $this->rectangle->getPosition_0();
        $positionNumber3d->x = (-(\JR::f32($viewPosition->getX_0())));
        $positionNumber3d->z = (-(\JR::f32($viewPosition->getY_0())));
        $positionNumber3d->y = \JR::f32(\JR::i32($viewPosition->getZ_0() + $this->allbinaryLayer->getHeight_0()));
        $this->object3dProcessor->drawObject_2($gl, $this->rectangle);
    }
}

\org\allbinary\game\health\HealthBarThreedAnimation::jclinit();

