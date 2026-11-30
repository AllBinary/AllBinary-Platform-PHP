<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $IIOIMAGE_POOL_NAME = null;
    public $CREATE_BUFFERED_IMAGE = null;
    public static $jci_ImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageUtil) {
            return;
        }
        self::$jci_ImageUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageUtil())->jinit_ImageUtil_0();
    }

    public function initFields_ImageUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->IIOIMAGE_POOL_NAME = 'IIOIMAGE_POOL_NAME';
        $this->CREATE_BUFFERED_IMAGE = 'createBufferedImage';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageUtil();
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        } catch (\Throwable $jxN95249) {
            $jcN95249 = \JR::caught($jxN95249);
            if (($jcN95249 instanceof \java\lang\Exception)) {
                $e = $jcN95249;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN95249;
            }
        }
        return $this;
    }
    public function create_2($width, $height) {
        $display = \org\microemu\app\BareMain::$shell->getDisplay_0();
        return (new \org\eclipse\swt\graphics\Image())->jinit_Image_3($display, $width, $height);
    }
    public function createBufferedImage_3($bufferedImageArray, $percent, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $bufferedImage = null;
        $imageData = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $imageData = $bufferedImage->getImageData_0();
            $newWidth = (\JR::idiv(\JR::i32($imageData->width * $percent), 100));
            $newHeight = (\JR::idiv(\JR::i32($imageData->height * $percent), 100));
            $scaledBufferedImageArray[$index] = $this->createBufferedImage5_4($bufferedImage, $newWidth, $newHeight, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImage2_3($bufferedImageArray, $percent, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $bufferedImage = null;
        $imageData = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $imageData = $bufferedImage->getImageData_0();
            $newWidth = \JR::d2i((\JR::f32(\JR::f32($imageData->width) * $percent)));
            $newHeight = \JR::d2i((\JR::f32(\JR::f32($imageData->height) * $percent)));
            $scaledBufferedImageArray[$index] = $this->createBufferedImage5_4($bufferedImage, $newWidth, $newHeight, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImage3_4($bufferedImageArray, $width, $height, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $scaledBufferedImageArray[$index] = $this->createBufferedImage5_4($bufferedImageArray[$index], $width, $height, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImage4_3($bufferedImage, $newWidth, $newHeight) {
        return $this->createBufferedImage5_4($bufferedImage, $newWidth, $newHeight, true);
    }
    public function createBufferedImage5_4($bufferedImage, $newWidth, $newHeight, $scale) {
        return $this->createBufferedImage6_5($bufferedImage, $newWidth, $newHeight, $scale, false);
    }
    public function createBufferedImage6_5($bufferedImage, $newWidth, $newHeight, $scale, $allowTranslate) {
        $imageData = $bufferedImage->getImageData_0();
        $width = \JR::f32($imageData->width);
        $height = \JR::f32($imageData->height);
        $d_newWidth = \JR::f32($newWidth);
        $d_newHeight = \JR::f32($newHeight);
        $widthRatio = \JR::f32(\JR::ddiv($d_newWidth, $width));
        $heightRatio = \JR::f32(\JR::ddiv($d_newHeight, $height));
        $ratioX = \JR::f32(1.0);
        $ratioY = \JR::f32(1.0);
        if ($scale) {
            $ratioX = $widthRatio;
            $ratioY = $heightRatio;
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->appendfloat_1($width)->append_1($this->commonSeps->FORWARD_SLASH)->appendfloat_1($height)->append_1($this->commonSeps->COLON)->appendint_1($newWidth)->append_1($this->commonSeps->FORWARD_SLASH)->appendint_1($newHeight)->append_1($this->commonSeps->COLON)->appendfloat_1($widthRatio)->append_1($this->commonSeps->FORWARD_SLASH)->appendfloat_1($heightRatio)->toString_0(), $this, $this->CREATE_BUFFERED_IMAGE);
        $dx = 0.0;
        $dy = 0.0;
        if (((!$scale) && $allowTranslate)) {
            $dx = \JR::f32(\JR::ddiv((\JR::f32(\JR::f32($newWidth) - $width)), 2.0));
            $dy = \JR::f32(\JR::ddiv((\JR::f32(\JR::f32($newHeight) - $height)), 2.0));
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Translate dx: ')->appendfloat_1($dx)->append_1(' dy: ')->appendfloat_1($dy)->toString_0(), $this, $this->CREATE_BUFFERED_IMAGE);
        }
        $newBufferedImage = (new \org\eclipse\swt\graphics\Image())->jinit_Image_3(\org\microemu\app\BareMain::$shell->getDisplay_0(), $newWidth, $newHeight);
        $gc = (new \org\eclipse\swt\graphics\GC())->jinit_GC_1($newBufferedImage);
        $affineTransform = (new \org\eclipse\swt\graphics\Transform())->jinit_Transform_1($gc->getDevice_0());
        $affineTransform->scale_2($ratioX, $ratioY);
        $affineTransform->translate_2($dx, $dy);
        $gc->setTransform_1($affineTransform);
        $gc->setAntialias_1(\org\eclipse\swt\SWT::$ON);
        $gc->setInterpolation_1(\org\eclipse\swt\SWT::$HIGH);
        $gc->drawImage_9($bufferedImage, 0, 0, $bufferedImage->getBounds_0()->width, $bufferedImage->getBounds_0()->height, 0, 0, $newWidth, $newHeight);
        $gc->dispose_0();
        return $newBufferedImage;
    }
    public function drawTransformedImage_6($image, $parent, $dx, $dy, $width, $height) {
        $imageCanvas = (new \org\eclipse\swt\widgets\Canvas())->jinit_Canvas_2($parent, \org\eclipse\swt\SWT::$NONE);
        $imageCanvas->addPaintListener_1((new \org\allbinary\media\image\ImageUtil_ImageUtil_Anon_drawTransformedImage_1())->jinit_ImageUtil_ImageUtil_Anon_drawTransformedImage_1_5($dx, $dy, $image, $width, $height));
        return $imageCanvas;
    }
    public function toString_1($bufferedImage) {
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $imageData = $bufferedImage->getImageData_0();
        $stringBuffer->append_1(' org.eclipse.swt.graphics.Image: ');
        $stringBuffer->append_1($commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($imageData->width);
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($imageData->height);
        $stringBuffer->append_1(' Type: ');
        $stringBuffer->appendint_1($imageData->type);
        return $stringBuffer->toString_0();
    }
}

class ImageUtil_ImageUtil_Anon_drawTransformedImage_1 extends \java\lang\Object_ implements \org\eclipse\swt\events\PaintListener {
    public $dx = 0;
    public $dy = 0;
    public $image = null;
    public $width = 0;
    public $height = 0;
    public static $jci_ImageUtil_ImageUtil_Anon_drawTransformedImage_1 = false;

    public static function jclinit() {
        if (self::$jci_ImageUtil_ImageUtil_Anon_drawTransformedImage_1) {
            return;
        }
        self::$jci_ImageUtil_ImageUtil_Anon_drawTransformedImage_1 = true;
    }

    public function initFields_ImageUtil_ImageUtil_Anon_drawTransformedImage_1() {
        return $this;
    }
        public function jinit_ImageUtil_ImageUtil_Anon_drawTransformedImage_1_5($dx, $dy, $image, $width, $height) {
            $this->jinit_Object_0();
            $this->initFields_ImageUtil_ImageUtil_Anon_drawTransformedImage_1();
            $this->dx = $dx;
            $this->dy = $dy;
            $this->image = $image;
            $this->width = $width;
            $this->height = $height;
            return $this;
        }
        public function paintControl_1($event) {
            $gc = $event->gc;
            $affineTransform = (new \org\eclipse\swt\graphics\Transform())->jinit_Transform_1($gc->getDevice_0());
            $affineTransform->translate_2($this->dx, $this->dy);
            $gc->setAntialias_1(\org\eclipse\swt\SWT::$ON);
            $gc->setInterpolation_1(\org\eclipse\swt\SWT::$HIGH);
            $gc->drawImage_9($this->image, 0, 0, $this->image->getBounds_0()->width, $this->image->getBounds_0()->height, 0, 0, $this->width, $this->height);
        }
}

\org\allbinary\media\image\ImageUtil::jclinit();
\org\allbinary\media\image\ImageUtil_ImageUtil_Anon_drawTransformedImage_1::jclinit();

