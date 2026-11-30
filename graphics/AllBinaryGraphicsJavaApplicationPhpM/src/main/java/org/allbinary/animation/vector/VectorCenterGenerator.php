<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class VectorCenterGenerator extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $minX = 0;
    public $minY = 0;
    public $maxX = 0;
    public $maxY = 0;
    public $dx = 0;
    public $dy = 0;
    public $width = 0;
    public $height = 0;
    public static $jci_VectorCenterGenerator = false;

    public static function jclinit() {
        if (self::$jci_VectorCenterGenerator) {
            return;
        }
        self::$jci_VectorCenterGenerator = true;
    }

    public function initFields_VectorCenterGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->minX = \java\lang\Integer::$MAX_VALUE;
        $this->minY = \java\lang\Integer::$MAX_VALUE;
        $this->maxX = \java\lang\Integer::$MIN_VALUE;
        $this->maxY = \java\lang\Integer::$MIN_VALUE;
        $this->dx = 0;
        $this->dy = 0;
        return $this;
    }
    public function jinit_VectorCenterGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_VectorCenterGenerator();
        return $this;
    }
    public function calculate_1($hashMap) {
        $graphicItemArray = $hashMap->keySet_0()->toArray_0();
        $size = \count($graphicItemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $hashMap->get_1($graphicItemArray[$index]);
            if ((\JR::same($item->getName_0(), \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem::getStaticName_0()))) {
                $this->getInstance_1($item->getPointsInterface_0()->getPoints_0());
            }
        }
        $this->logUtil->putF_3(((((((('minX: ' . ($this->minX)) . ' minY: ') . ($this->minY)) . ' maxX: ') . ($this->maxX)) . ' maxY: ') . ($this->maxY)), $this, $this->commonStrings->GET_INSTANCE);
        $this->setWidth_1(\JR::i32($this->maxX - $this->minX));
        $this->setHeight_1(\JR::i32($this->maxY - $this->minY));
        $max = $this->getWidth_0();
        if (($this->getHeight_0() > $max)) {
            $max = $this->getHeight_0();
        }
        $middle = \JR::idiv($max, 2);
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $s = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonLabels->WIDTH_LABEL)->appendint_1($this->getWidth_0())->append_1($commonLabels->HEIGHT_LABEL)->appendint_1($this->getHeight_0())->append_1(' max: ')->appendint_1($max)->append_1(' middle: ')->appendint_1($middle)->toString_0();
        $this->logUtil->putF_3($s, $this, $this->commonStrings->GET_INSTANCE);
        $currentMiddleX = \JR::i32($this->minX + \JR::idiv($this->getWidth_0(), 2));
        $currentMiddleY = \JR::i32($this->minY + \JR::idiv($this->getHeight_0(), 2));
        $this->dx = \JR::i32($middle - $currentMiddleX);
        $this->dy = \JR::i32($middle - $currentMiddleY);
    }
    public function transform_1($hashMap) {
        $this->calculate_1($hashMap);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(' dx: ')->appendint_1($this->dx)->append_1(' dy: ')->appendint_1($this->dy)->toString_0(), $this, $this->commonStrings->GET_INSTANCE);
        $graphicItemArray = $hashMap->keySet_0()->toArray_0();
        $size = \count($graphicItemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $hashMap->get_1($graphicItemArray[$index]);
            $list = \org\allbinary\animation\vector\VectorCenterGenerator::translate_3($item->getPointsInterface_0()->getPoints_0(), $this->dx, $this->dy);
            $newPoints = (new \org\allbinary\graphics\j2me\workarea\tools\Points())->jinit_Points_0();
            $newPoints->addPoints_1($list);
            $item->setPointsInterface_1($newPoints);
        }
    }
    public function getInstance_1($pointVector) {
        try {
            $size = $pointVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $point = $pointVector->get_1($index);
                if (($point->getX_0() < $this->minX)) {
                    $this->minX = $point->getX_0();
                }
                if (($point->getX_0() > $this->maxX)) {
                    $this->maxX = $point->getX_0();
                }
                if (($point->getY_0() < $this->minY)) {
                    $this->minY = $point->getY_0();
                }
                if (($point->getY_0() > $this->maxY)) {
                    $this->maxY = $point->getY_0();
                }
            }
        } catch (\Throwable $jxN71811) {
            $jcN71811 = \JR::caught($jxN71811);
            if (($jcN71811 instanceof \java\lang\Exception)) {
                $e = $jcN71811;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            throw \JR::t($e);
            } else {
                throw $jxN71811;
            }
        }
    }
    public static function translate_3($list, $x, $y) {
        $graphicsPipe = (new \org\allbinary\graphics\pipeline\BasicGraphicsPipeline())->jinit_BasicGraphicsPipeline_1($list);
        $graphicsPipe->createMatrix_0();
        $graphicsPipe->translate_2($x, $y);
        return $graphicsPipe->getMatrix_0();
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
}

\org\allbinary\animation\vector\VectorCenterGenerator::jclinit();

