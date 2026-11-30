<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\analysis;

class ImageAnalysis extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ImageAnalysis = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageAnalysis) {
            return;
        }
        self::$jci_ImageAnalysis = true;
        self::$instance = (new \org\allbinary\media\image\analysis\ImageAnalysis())->jinit_ImageAnalysis_0();
    }

    public function initFields_ImageAnalysis() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageAnalysis_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageAnalysis();
        return $this;
    }
    public function process_2($bufferedImageArray, $colorRangeInterface) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($colorRangeInterface->toString_0())), $this, $commonStrings->PROCESS);
        $imageAnalysisResultsArray = \JR::newArray(\count($bufferedImageArray), null);
        $index = 0;
        for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
            $imageAnalysisResultsArray[$index] = \org\allbinary\media\image\analysis\ImageAnalysis::process_2($bufferedImageArray[$index], $colorRangeInterface);
        }
        return $imageAnalysisResultsArray;
    }
    public static function process_2($bufferedImage, $colorRangeInterface) {
        $imageAnalysisResults = (new \org\allbinary\media\image\analysis\ImageAnalysisResults())->jinit_ImageAnalysisResults_0();
        $redTotal = 0;
        $greenTotal = 0;
        $blueTotal = 0;
        $indexY = 0;
        for (; ($indexY < $bufferedImage->getHeight_0()); $indexY = \JR::i32($indexY + 1)) {
            $indexX = 0;
            for (; ($indexX < $bufferedImage->getWidth_0()); $indexX = \JR::i32($indexX + 1)) {
                $keyInteger = \java\lang\Integer::valueOf_1($bufferedImage->getRGB_2($indexX, $indexY));
                $colorCacheable = \org\allbinary\graphics\color\ColorCacheFactory::getInstance_0()->get_1($keyInteger);
                $color = $colorCacheable->getColor_0();
                \org\allbinary\media\image\analysis\ImageAnalysis::processColorRangeResults_3($imageAnalysisResults, $colorRangeInterface, $color);
                \org\allbinary\media\image\analysis\ImageAnalysis::processImageColorResults_3($imageAnalysisResults->getImageColorResults_0(), $colorRangeInterface, $color);
                $redTotal = \JR::ladd($redTotal, $color->getRed_0());
                $greenTotal = \JR::ladd($greenTotal, $color->getGreen_0());
                $blueTotal = \JR::ladd($blueTotal, $color->getBlue_0());
            }
        }
        $totalPixels = $imageAnalysisResults->getImageColorRangeResults_0()->getTotalPixelsChecked_0();
        $colorAverage = $imageAnalysisResults->getImageColorResults_0()->getColorAverage_0();
        $colorAverage->setAvgRed_1(\JR::f32(\JR::ddiv(\JR::f32($redTotal), \JR::f32($totalPixels))));
        $colorAverage->setAvgGreen_1(\JR::f32(\JR::ddiv(\JR::f32($greenTotal), \JR::f32($totalPixels))));
        $colorAverage->setAvgBlue_1(\JR::f32(\JR::ddiv(\JR::f32($blueTotal), \JR::f32($totalPixels))));
        return $imageAnalysisResults;
    }
    public static function processColorRangeResults_3($imageAnalysisResults, $colorRangeInterface, $color) {
        if ($colorRangeInterface->isInRange_1($color)) {
            $imageAnalysisResults->getImageColorRangeResults_0()->addMatchingPixelsChecked_0();
        } else {
        }
        $imageAnalysisResults->getImageColorRangeResults_0()->addTotalPixelsChecked_0();
    }
    public static function processImageColorResults_3($imageColorResults, $colorRangeInterface, $color) {
        if (($color->getRed_0() < $imageColorResults->getColorRange_0()->getMinRed_0())) {
            $imageColorResults->getColorRange_0()->setMinRed_1($color->getRed_0());
        }
        if (($color->getGreen_0() < $imageColorResults->getColorRange_0()->getMinGreen_0())) {
            $imageColorResults->getColorRange_0()->setMinGreen_1($color->getGreen_0());
        }
        if (($color->getBlue_0() < $imageColorResults->getColorRange_0()->getMinBlue_0())) {
            $imageColorResults->getColorRange_0()->setMinBlue_1($color->getBlue_0());
        }
        if (($color->getRed_0() > $imageColorResults->getColorRange_0()->getMaxRed_0())) {
            $imageColorResults->getColorRange_0()->setMaxRed_1($color->getRed_0());
        }
        if (($color->getGreen_0() > $imageColorResults->getColorRange_0()->getMaxGreen_0())) {
            $imageColorResults->getColorRange_0()->setMaxGreen_1($color->getGreen_0());
        }
        if (($color->getBlue_0() > $imageColorResults->getColorRange_0()->getMaxBlue_0())) {
            $imageColorResults->getColorRange_0()->setMaxBlue_1($color->getBlue_0());
        }
    }
}

\org\allbinary\media\image\analysis\ImageAnalysis::jclinit();

