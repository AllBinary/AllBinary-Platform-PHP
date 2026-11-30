<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorMirrorGenerator extends \java\lang\Object_ {
    public $logUtil = null;
    public $vectorAnimationUtil = null;
    public static $jci_VectorMirrorGenerator = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VectorMirrorGenerator) {
            return;
        }
        self::$jci_VectorMirrorGenerator = true;
        self::$instance = (new \org\allbinary\animation\VectorMirrorGenerator())->jinit_VectorMirrorGenerator_0();
    }

    public function initFields_VectorMirrorGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->vectorAnimationUtil = \org\allbinary\animation\VectorAnimationUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_VectorMirrorGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_VectorMirrorGenerator();
        return $this;
    }
    public function getInstance_2_intAAA_int($points, $width) {
        try {
            $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
            $pointBasicArrayList = null;
            $nextPoints = null;
            $size2 = 0;
            $size = \count($points);
            $pointsBasicArrayList = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1($size);
            $frame = 0;
            for (; ($frame < $size); $frame = \JR::i32($frame + 1)) {
                $nextPoints = $points[$frame];
                $size2 = \count($nextPoints);
                $pointBasicArrayList = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1($size2);
                $index = 0;
                for (; ($index < $size2); $index = \JR::i32($index + 1)) {
                    $pointBasicArrayList->add_1($pointFactory->createXY_2($nextPoints[$index][0], $nextPoints[$index][1]));
                }
                $pointsBasicArrayList->add_1($pointBasicArrayList);
            }
            $index = 0;
            for (; ($index < \count($points)); $index = \JR::i32($index + 1)) {
                $pointsBasicArrayList->add_1($this->getInstance_2($pointsBasicArrayList->objectArray[$index], $width));
            }
            $newPoints = $this->vectorAnimationUtil->toAnimationArrayFromListOfPointList_1($pointsBasicArrayList);
            return $newPoints;
        } catch (\Throwable $jxN68469) {
            $jcN68469 = \JR::caught($jxN68469);
            if (($jcN68469 instanceof \java\lang\Exception)) {
                $e = $jcN68469;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY_ARRAY;
            } else {
                throw $jxN68469;
            }
        }
    }
    public function getInstance_2_BasicArrayList_int($pointBasicArrayList, $width) {
        $graphicsPipe = (new \org\allbinary\graphics\pipeline\BasicGraphicsPipeline())->jinit_BasicGraphicsPipeline_1($pointBasicArrayList);
        $graphicsPipe->createMatrix_0();
        $graphicsPipe->mirror_1($width);
        return $graphicsPipe->getMatrix_0();
    }
    public function getInstance_2($a1, $a2) {
        if (\JR::isArr($a1) && \JR::isInt($a2)) {
            return $this->getInstance_2_intAAA_int($a1, $a2);
        }
        if (\JR::isA($a1, 'BasicArrayList') && \JR::isInt($a2)) {
            return $this->getInstance_2_BasicArrayList_int($a1, $a2);
        }
        return $this->getInstance_2_intAAA_int($a1, $a2);
    }
}

\org\allbinary\animation\VectorMirrorGenerator::jclinit();

