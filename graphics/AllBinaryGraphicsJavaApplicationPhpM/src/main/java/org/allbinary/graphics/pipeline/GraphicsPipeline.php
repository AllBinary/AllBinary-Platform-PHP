<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\pipeline;

class GraphicsPipeline extends \org\allbinary\graphics\pipeline\BasicGraphicsPipeline {
    public static $jci_GraphicsPipeline = false;

    public static function jclinit() {
        if (self::$jci_GraphicsPipeline) {
            return;
        }
        self::$jci_GraphicsPipeline = true;
    }

    public function initFields_GraphicsPipeline() {
        return $this;
    }
    public function jinit_GraphicsPipeline_1($points) {
        $this->jinit_BasicGraphicsPipeline_1($points);
        $this->initFields_GraphicsPipeline();
        return $this;
    }
    public function rotateTheta_1($aTheta) {
        $newVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $this->pointBasicArrayList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $secondPoint = $this->pointBasicArrayList->get_1($index);
            $secondX = (((((float) ($secondPoint->getX_0())) * \java\lang\Math::cos_1($aTheta))) - ((((float) ($secondPoint->getY_0())) * \java\lang\Math::sin_1($aTheta))));
            $secondY = (((((float) ($secondPoint->getX_0())) * \java\lang\Math::sin_1($aTheta))) + ((((float) ($secondPoint->getY_0())) * \java\lang\Math::cos_1($aTheta))));
            $point = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2((\JR::d2i($secondX)), (\JR::d2i($secondY)));
            $newVector->add_1($point);
        }
        $this->pointBasicArrayList = $newVector;
    }
}

\org\allbinary\graphics\pipeline\GraphicsPipeline::jclinit();

