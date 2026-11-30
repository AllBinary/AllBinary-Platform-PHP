<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class MirrorImageUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $imageUtil = null;
    public static $jci_MirrorImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MirrorImageUtil) {
            return;
        }
        self::$jci_MirrorImageUtil = true;
        self::$instance = (new \org\allbinary\media\image\MirrorImageUtil())->jinit_MirrorImageUtil_0();
    }

    public function initFields_MirrorImageUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MirrorImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MirrorImageUtil();
        return $this;
    }
    public function getImage_3($bufferedImage, $verticle, $horizontal) {
        $this->logUtil->putF_3('Starting', $this, 'getImage');
        $newBufferedImage = $this->imageUtil->create_2($bufferedImage->getWidth_1(null), $bufferedImage->getHeight_1(null));
        $g = $newBufferedImage->createGraphics_0();
        if ($verticle) {
            $tx = \java\awt\geom\AffineTransform::getScaleInstance_2(1, -1);
            $tx->translate_2(0, (-$bufferedImage->getHeight_1(null)));
            $op = (new \java\awt\image\AffineTransformOp())->jinit_AffineTransformOp_2($tx, \java\awt\image\AffineTransformOp::$TYPE_NEAREST_NEIGHBOR);
            $bufferedImage = $op->filter_2($bufferedImage, null);
        }
        if ($horizontal) {
            $tx = \java\awt\geom\AffineTransform::getScaleInstance_2(-1, 1);
            $tx->translate_2((-$bufferedImage->getWidth_1(null)), 0);
            $op = (new \java\awt\image\AffineTransformOp())->jinit_AffineTransformOp_2($tx, \java\awt\image\AffineTransformOp::$TYPE_NEAREST_NEIGHBOR);
            $bufferedImage = $op->filter_2($bufferedImage, null);
        }
        $g->drawImage_6($bufferedImage, 0, 0, $bufferedImage->getWidth_1(null), $bufferedImage->getHeight_1(null), null);
        $g->dispose_0();
        return $newBufferedImage;
    }
    public function getImages_3($bufferedImage, $verticle, $horizontal) {
        $width = $bufferedImage->getWidth_0();
        $height = $bufferedImage->getHeight_0();
        $cellHeight = $height;
        $cellWidth = $height;
        $numberOfFramesPerOrientation = \JR::idiv($width, $cellWidth);
        $numberOfFrames = $numberOfFramesPerOrientation;
        if ($verticle) {
            $numberOfFrames = \JR::i32($numberOfFrames * 2);
        }
        if ($horizontal) {
            $numberOfFrames = \JR::i32($numberOfFrames * 2);
        }
        $this->logUtil->putF_3(((('numberOfFramesPerOrientation: ' . ($numberOfFramesPerOrientation)) . ' numberOfFrames: ') . ($numberOfFrames)), $this, 'getImages');
        $bufferedImageArray = \JR::newArray($numberOfFrames, null);
        $y = 0;
        $index = 0;
        for (; ($index < $numberOfFramesPerOrientation); $index = \JR::i32($index + 1)) {
            $x = \JR::i32($index * $cellWidth);
            $bufferedImageArray[$index] = $bufferedImage->getSubimage_4($x, $y, $cellWidth, $cellHeight);
        }
        $index = 0;
        for (; ($index < $numberOfFramesPerOrientation); $index = \JR::i32($index + 1)) {
            $bufferedImageArray[\JR::i32($index + $numberOfFramesPerOrientation)] = $this->getImage_3($bufferedImageArray[$index], $verticle, $horizontal);
        }
        return $bufferedImageArray;
    }
}

\org\allbinary\media\image\MirrorImageUtil::jclinit();

