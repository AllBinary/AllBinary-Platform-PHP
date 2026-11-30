<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImagesRatioUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $imageUtil = null;
    public static $jci_ImagesRatioUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImagesRatioUtil) {
            return;
        }
        self::$jci_ImagesRatioUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImagesRatioUtil())->jinit_ImagesRatioUtil_0();
    }

    public function initFields_ImagesRatioUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImagesRatioUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImagesRatioUtil();
        return $this;
    }
    public function isEqual_2($bufferedImageArray, $totalImages) {
        $end = $totalImages;
        if ((\count($bufferedImageArray) < $totalImages)) {
            $end = \count($bufferedImageArray);
        }
        $ratio = (\JR::ddiv(((float) ($bufferedImageArray[0]->getWidth_0())), ((float) ($bufferedImageArray[0]->getHeight_0()))));
        $index = 1;
        for (; ($index < $end); $index = \JR::i32($index + 1)) {
            if (($ratio != (\JR::ddiv(((float) ($bufferedImageArray[$index]->getWidth_0())), ((float) ($bufferedImageArray[$index]->getHeight_0())))))) {
                return false;
            }
        }
        return true;
    }
    public function getAverage_2($bufferedImageArray, $totalImages) {
        $ratio = 0.0;
        $end = $totalImages;
        if ((\count($bufferedImageArray) < $totalImages)) {
            $end = \count($bufferedImageArray);
        }
        $index = 0;
        for (; ($index < $end); $index = \JR::i32($index + 1)) {
            $ratio = ($ratio + (\JR::ddiv(((float) ($bufferedImageArray[$index]->getWidth_0())), ((float) ($bufferedImageArray[$index]->getHeight_0())))));
        }
        return (\JR::ddiv($ratio, ((float) ($end))));
    }
    public function fudge_2($bufferedImage, $ratio) {
        $imageRatio = (\JR::ddiv(((float) ($bufferedImage->getWidth_0())), ((float) ($bufferedImage->getHeight_0()))));
        $point = (new \org\allbinary\media\image\Point())->jinit_Point_0();
        $newHeight = $bufferedImage->getHeight_0();
        $newWidth = $bufferedImage->getWidth_0();
        if (($ratio > $imageRatio)) {
            $newWidth = \JR::d2i(((((float) ($bufferedImage->getHeight_0())) * $ratio)));
            $point->x = \JR::idiv((\JR::i32($newWidth - $bufferedImage->getWidth_0())), 2);
        } else {
            $newHeight = \JR::d2i((\JR::ddiv(((float) ($bufferedImage->getWidth_0())), $ratio)));
            $point->y = \JR::idiv((\JR::i32($newHeight - $bufferedImage->getHeight_0())), 2);
        }
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $this->logUtil->putF_3((((((((((\JR::s($commonLabels->WIDTH_LABEL) . ($bufferedImage->getWidth_0())) . ' newWidth: ') . ($newWidth)) . \JR::s($commonLabels->HEIGHT_LABEL)) . ($bufferedImage->getHeight_0())) . ' newHeight: ') . ($newHeight)) . ' needed ratio: ') . \JR::dstr((\JR::ddiv(((float) ($newWidth)), ((float) ($newHeight)))))), $this, 'fudge');
        $newBufferedImage = $this->imageUtil->create_2($newWidth, $newHeight);
        $g = $newBufferedImage->createGraphics_0();
        if (($point->x > 0)) {
            $firstColumnBufferedImage = $bufferedImage->getSubimage_4(0, 0, 1, $bufferedImage->getHeight_0());
            $lastColumnBufferedImage = $bufferedImage->getSubimage_4(\JR::i32($bufferedImage->getWidth_0() - 1), 0, 1, $bufferedImage->getHeight_0());
            $this->logUtil->putF_3('Draw some columns to fill in gap', $this, 'fudge');
            $index = 0;
            for (; ($index < $point->x); $index = \JR::i32($index + 1)) {
                $g->drawImage_4($firstColumnBufferedImage, $index, 0, null);
                $g->drawImage_4($lastColumnBufferedImage, \JR::i32($newWidth - $index), 0, null);
            }
        }
        if (($point->y > 0)) {
            $firstRowBufferedImage = $bufferedImage->getSubimage_4(0, 0, $bufferedImage->getWidth_0(), 1);
            $lastRowBufferedImage = $bufferedImage->getSubimage_4(0, \JR::i32($bufferedImage->getHeight_0() - 1), $bufferedImage->getWidth_0(), 1);
            $this->logUtil->putF_3('Draw some rows to fill in gap', $this, 'fudge');
            $index = 0;
            for (; ($index < $point->y); $index = \JR::i32($index + 1)) {
                $g->drawImage_4($firstRowBufferedImage, 0, $index, null);
                $g->drawImage_4($lastRowBufferedImage, 0, \JR::i32($newHeight - $index), null);
            }
        }
        $g->drawImage_6($bufferedImage, $point->x, $point->y, $bufferedImage->getWidth_0(), $bufferedImage->getHeight_0(), null);
        return $newBufferedImage;
    }
    public function fudge_3($bufferedImageArray, $totalImages, $ratio) {
        $end = $totalImages;
        if ((\count($bufferedImageArray) < $totalImages)) {
            $end = \count($bufferedImageArray);
        }
        $fudgedBufferedImageArray = \JR::newArray($end, null);
        $index = 0;
        for (; ($index < $end); $index = \JR::i32($index + 1)) {
            $fudgedBufferedImageArray[$index] = $this->fudge_2($bufferedImageArray[$index], $ratio);
        }
        return $fudgedBufferedImageArray;
    }
}

\org\allbinary\media\image\ImagesRatioUtil::jclinit();

