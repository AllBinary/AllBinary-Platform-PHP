<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageCopyUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $gameFeatureFactory = null;
    public $features = null;
    public $openGLFeatureFactory = null;
    public $openGLUtil = null;
    public $openGLESImageExclusionUtil = null;
    public $NO_COPY = null;
    public $UNABLE = null;
    public $INFORMATION = null;
    public $LEADERBOARD = null;
    public static $jci_ImageCopyUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageCopyUtil) {
            return;
        }
        self::$jci_ImageCopyUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageCopyUtil())->jinit_ImageCopyUtil_0();
    }

    public function initFields_ImageCopyUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->gameFeatureFactory = \org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0();
        $this->features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $this->openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        $this->openGLUtil = \org\allbinary\graphics\opengles\OpenGLUtil::getInstance_0();
        $this->openGLESImageExclusionUtil = \org\allbinary\image\opengles\OpenGLESImageExclusionUtil::getInstance_0();
        $this->NO_COPY = 'SWT should not copy images after initial loading as the alpha is not honored';
        $this->UNABLE = 'Unable to scale image without dimensions';
        $this->INFORMATION = 'about_';
        $this->LEADERBOARD = 'leaderboard';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageCopyUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCopyUtil();
        return $this;
    }
    public function createImageForRotation_1($originalImage) {
        if ($this->features->isFeature_1($this->openGLFeatureFactory->OPENGL)) {
            $image = $originalImage;
            $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::addImage_2($this->openGLUtil, $image);
            return $image;
        } else {
            return $this->createImage_1($originalImage);
        }
    }
    public function createImage_1($originalImage) {
        if ((!$this->features->isFeature_1($this->gameFeatureFactory->POST_IMAGE_LOADING_MODIFICATION))) {
            $this->logUtil->putF_3($this->NO_COPY, $this, $this->commonStrings->CONSTRUCTOR);
            return $originalImage;
        }
        $originalImage2 = $originalImage;
        if ($this->features->isFeature_1($this->openGLFeatureFactory->OPENGL)) {
            if (($originalImage->getType_0() >= \org\allbinary\image\opengles\OpenGLESImage::$TYPE)) {
                $openGLESImage = \org\allbinary\media\image\SwtOpenGLESImageBridge::getOpenGLESImage_1($originalImage);
                $originalImage2 = \org\allbinary\media\image\SwtOpenGLESImageBridge::getBitmapImage_1($openGLESImage);
            }
        }
        $image = null;
        if ($originalImage2->isMutable_0()) {
            $originalMutableImage = $originalImage2;
            $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_1(\org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($originalMutableImage->image->getImageData_0()));
        } else {
            $originalImmutableImage = $originalImage2;
            $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_1(\org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($originalImmutableImage->image->getImageData_0()));
        }
        $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::addImage_2($this->openGLUtil, $image);
        return $image;
    }
    public function createImageWH_4($originalImage, $width, $height, $mutable) {
        $originalImage2 = $originalImage;
        if ((!$this->features->isFeature_1($this->gameFeatureFactory->POST_IMAGE_LOADING_MODIFICATION))) {
            $this->logUtil->putF_3($this->NO_COPY, $this, $this->commonStrings->CONSTRUCTOR);
            return $originalImage;
        }
        if ($this->features->isFeature_1($this->openGLFeatureFactory->OPENGL)) {
            if (\org\allbinary\media\image\SwtOpenGLESImageBridge::isCustomScaling_2($this->openGLESImageExclusionUtil, $originalImage)) {
                return $this->createImage2_4($originalImage, $width, $height, $mutable);
            }
            if (($originalImage->getType_0() >= \org\allbinary\image\opengles\OpenGLESImage::$TYPE)) {
                $openGLESImage = \org\allbinary\media\image\SwtOpenGLESImageBridge::getOpenGLESImage_1($originalImage);
                $originalImage2 = \org\allbinary\media\image\SwtOpenGLESImageBridge::getBitmapImage_1($openGLESImage);
            }
        }
        $image = null;
        if (($originalImage2->isMutable_0() && $mutable)) {
            $originalMutableImage = $originalImage2;
            if (($originalMutableImage->getImage_0() !== null)) {
                $imageData2 = $originalMutableImage->image->getImageData_0();
                $imageData = $imageData2->scaledTo_2($width, $height);
                $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_1(\org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($imageData));
            } else {
                $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_2($originalMutableImage->getName_0(), (new \org\microemu\device\swt\PostLoadSwtMutableImageProcessor())->jinit_PostLoadSwtMutableImageProcessor_1($originalMutableImage));
            }
        } else {
            $originalImmutableImage = $originalImage2;
            if (($originalImmutableImage->getImage_0() !== null)) {
                $imageData2 = $originalImmutableImage->image->getImageData_0();
                if ((($width > 0) && ($height > 0))) {
                    $imageData = $imageData2->scaledTo_2($width, $height);
                    $image = (new \org\microemu\device\swt\SwtImmutableImage())->jinit_SwtImmutableImage_2($originalImage->getName_0(), \org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($imageData));
                } else {
                    $this->logUtil->putF_3($this->UNABLE, $this, $this->commonStrings->CONSTRUCTOR);
                    $image = (new \org\microemu\device\swt\SwtImmutableImage())->jinit_SwtImmutableImage_2($originalImmutableImage->getName_0(), (new \org\microemu\device\swt\PostLoadSwtImmutableImageProcessor())->jinit_PostLoadSwtImmutableImageProcessor_1($originalImmutableImage));
                }
            } else {
                $image = (new \org\microemu\device\swt\SwtImmutableImage())->jinit_SwtImmutableImage_2($originalImmutableImage->getName_0(), (new \org\microemu\device\swt\PostLoadSwtImmutableImageProcessor())->jinit_PostLoadSwtImmutableImageProcessor_1($originalImmutableImage));
            }
        }
        $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::addImage_2($this->openGLUtil, $image);
        return $image;
    }
    public function createImage2_4($originalImage, $width, $height, $mutable) {
        $originalImage2 = $originalImage;
        if ((!$this->features->isFeature_1($this->gameFeatureFactory->POST_IMAGE_LOADING_MODIFICATION))) {
            $this->logUtil->putF_3($this->NO_COPY, $this, $this->commonStrings->CONSTRUCTOR);
            return $originalImage;
        }
        $image = null;
        if ($this->features->isFeature_1($this->openGLFeatureFactory->OPENGL)) {
            $displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
            if (($originalImage->getType_0() >= \org\allbinary\image\opengles\OpenGLESImage::$TYPE)) {
                $openGLESImage = \org\allbinary\media\image\SwtOpenGLESImageBridge::getOpenGLESImage_1($originalImage);
                $openGLESImageProperties = $openGLESImage->openGLESImageProperties;
                $openGLWidth = $openGLESImage->openGLBitmap->getWidth_0();
                $openGLHeight = $openGLESImage->openGLBitmap->getHeight_0();
                $openGLESImageProperties->scaleX2 = (\JR::f32(\JR::ddiv((\JR::f32($width)), \JR::f32($openGLWidth))));
                $openGLESImageProperties->scaleX = $openGLESImageProperties->scaleX2;
                $openGLESImageProperties->scaleY2 = (\JR::f32(\JR::ddiv((\JR::f32($height)), \JR::f32($openGLHeight))));
                $openGLESImageProperties->scaleY = $openGLESImageProperties->scaleY2;
                $openGLESImageProperties->scaleX = \JR::f32($openGLESImageProperties->scaleX * \JR::f32(0.75));
                $openGLESImageProperties->scaleY = \JR::f32($openGLESImageProperties->scaleY * \JR::f32(0.75));
                if ((\JR::irem($originalImage->getHeight_0(), 2) != 0)) {
                    $openGLESImageProperties->scaleX2 = \JR::f32($openGLESImageProperties->scaleX2 + \JR::f32(\JR::ddiv(\JR::f32(1.0), \JR::f32($openGLWidth))));
                    $openGLESImageProperties->scaleY2 = \JR::f32($openGLESImageProperties->scaleY2 + \JR::f32(\JR::ddiv(\JR::f32(1.0), \JR::f32($openGLHeight))));
                }
                $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::asImage_1($openGLESImage);
            } else {
                $image = $originalImage;
                $openGLESImage = \org\allbinary\media\image\SwtOpenGLESImageBridge::getOpenGLESImage_1(\org\allbinary\media\image\SwtOpenGLESImageBridge::addImage_2($this->openGLUtil, $image));
                $openGLESImageProperties = $openGLESImage->openGLESImageProperties;
                $openGLESImageProperties->scaleX2 = (\JR::f32(\JR::ddiv((\JR::f32($width)), \JR::f32($openGLESImage->getWidth_0()))));
                $openGLESImageProperties->scaleX = $openGLESImageProperties->scaleX2;
                $openGLESImageProperties->scaleY2 = (\JR::f32(\JR::ddiv((\JR::f32($height)), \JR::f32($openGLESImage->getHeight_0()))));
                $openGLESImageProperties->scaleY = $openGLESImageProperties->scaleY2;
                if (\JS::startsWith_1($image->getName_0(), $this->INFORMATION)) {
                    $openGLESImage->openGLESImageTranslate = (new \org\allbinary\image\opengles\OpenGLESDeviceImageTranslate())->jinit_OpenGLESDeviceImageTranslate_0();
                    $openGLESDeviceImageTranslate = $openGLESImage->openGLESImageTranslate;
                    $openGLESDeviceImageTranslate->translateX = \JR::f32(\JR::ddiv(\JR::f32(\JR::ddiv(\JR::f32($displayInfoSingleton->getLastWidth_0()), \JR::f32(1.4))), $openGLESImageProperties->scaleX));
                    $openGLESDeviceImageTranslate->translateY = \JR::f32(\JR::ddiv(\JR::f32(\JR::idiv($displayInfoSingleton->getLastHeight_0(), 4)), $openGLESImageProperties->scaleY));
                    $openGLESImageProperties->scaleX = \JR::f32($openGLESImageProperties->scaleX * \JR::f32(0.25));
                    $openGLESImageProperties->scaleY = \JR::f32($openGLESImageProperties->scaleY * \JR::f32(0.25));
                } else {
                    $openGLESImageProperties->scaleX = \JR::f32($openGLESImageProperties->scaleX * \JR::f32(0.75));
                    $openGLESImageProperties->scaleY = \JR::f32($openGLESImageProperties->scaleY * \JR::f32(0.75));
                    if (\JS::startsWith_1($image->getName_0(), $this->LEADERBOARD)) {
                        $openGLESImage->openGLESImageTranslate = (new \org\allbinary\image\opengles\OpenGLESDeviceImageTranslate())->jinit_OpenGLESDeviceImageTranslate_0();
                        $openGLESDeviceImageTranslate = $openGLESImage->openGLESImageTranslate;
                        $openGLESDeviceImageTranslate->translateX = \JR::f32(\JR::ddiv(\JR::f32(\JR::idiv(\JR::i32(-$displayInfoSingleton->getLastWidth_0()), 40)), $openGLESImageProperties->scaleX));
                    }
                    if (\JS::startsWith_1($image->getName_0(), $this->LEADERBOARD)) {
                    } else {
                        $openGLESImageProperties->scaleX = \JR::f32(1.0);
                        $openGLESImageProperties->scaleY = \JR::f32(1.0);
                    }
                }
                $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::asImage_1($openGLESImage);
            }
        } else {
            if (($originalImage2->isMutable_0() && $mutable)) {
                $originalMutableImage = $originalImage2;
                if (($originalMutableImage->getImage_0() !== null)) {
                    $imageData2 = $originalMutableImage->image->getImageData_0();
                    $imageData = $imageData2->scaledTo_2($width, $height);
                    $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_1(\org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($imageData));
                } else {
                    $image = (new \org\microemu\device\swt\SwtMutableImage())->jinit_SwtMutableImage_2($originalMutableImage->getName_0(), (new \org\microemu\device\swt\PostLoadSwtMutableImageProcessor())->jinit_PostLoadSwtMutableImageProcessor_1($originalMutableImage));
                }
            } else {
                $originalImmutableImage = $originalImage2;
                if (($originalImmutableImage->getImage_0() !== null)) {
                    $imageData2 = $originalImmutableImage->image->getImageData_0();
                    $imageData = $imageData2->scaledTo_2($width, $height);
                    $image = (new \org\microemu\device\swt\SwtImmutableImage())->jinit_SwtImmutableImage_2($originalImage->getName_0(), \org\microemu\app\ui\swt\SwtDeviceComponent::createImage_1($imageData));
                } else {
                    $image = (new \org\microemu\device\swt\SwtImmutableImage())->jinit_SwtImmutableImage_2($originalImmutableImage->getName_0(), (new \org\microemu\device\swt\PostLoadSwtImmutableImageProcessor())->jinit_PostLoadSwtImmutableImageProcessor_1($originalImmutableImage));
                }
            }
            $image = \org\allbinary\media\image\SwtOpenGLESImageBridge::addImage_2($this->openGLUtil, $image);
        }
        return $image;
    }
    public function createImageScale_3($originalImage, $canvasScale, $resize) {
        if ((!$this->features->isFeature_1($this->gameFeatureFactory->POST_IMAGE_LOADING_MODIFICATION))) {
            $this->logUtil->putF_3($this->NO_COPY, $this, $this->commonStrings->CONSTRUCTOR);
            return $originalImage;
        }
        $newWidth = \JR::d2i((\JR::f32(\JR::f32($originalImage->getWidth_0()) * $canvasScale)));
        $newHeight = \JR::d2i((\JR::f32(\JR::f32($originalImage->getHeight_0()) * $canvasScale)));
        if ($resize) {
            if (($newWidth < $newHeight)) {
                $newWidth = $newHeight;
            }
            if (($newHeight < $newWidth)) {
                $newHeight = $newWidth;
            }
        }
        $image = $this->createImageWH_4($originalImage, $newWidth, $newHeight, true);
        if ($image->isMutable_0()) {
            $originalImageData = ($originalImage->getImage_0())->getImageData_0();
            $mutableImage2 = $image;
            $halfWidthDelta = \JR::idiv((\JR::i32($newWidth - $originalImage->getWidth_0())), 2);
            $halfHeightDelta = \JR::idiv((\JR::i32($newHeight - $originalImage->getHeight_0())), 2);
            $originalPixelArray = \JR::newArray(\JR::i32($originalImage->getWidth_0() * $originalImage->getHeight_0()), 0);
            $newPixelArray = \JR::newArray(\JR::i32($image->getWidth_0() * $image->getHeight_0()), 0);
            $width = $originalImage->getWidth_0();
            $height = $originalImage->getHeight_0();
            $i = 0;
            for (; ($i < $height); $i = \JR::i32($i + 1)) {
                $originalImageData->getPixels_5(0, $i, $width, $originalPixelArray, (\JR::i32($i * $width)));
            }
            $index = $halfWidthDelta;
            for (; ($index < $width); $index = \JR::i32($index + 1)) {
                $index2 = $halfHeightDelta;
                for (; ($index2 < $height); $index2 = \JR::i32($index2 + 1)) {
                    $newPixelArray[\JR::i32($index + (\JR::i32($index2 * $width)))] = $originalPixelArray[\JR::i32((\JR::i32($index - $halfWidthDelta)) + (\JR::i32((\JR::i32($index2 - $halfHeightDelta)) * $width)))];
                }
            }
            ($mutableImage2->getImage_0())->getImageData_0()->setPixels_5(0, 0, $image->getWidth_0(), $newPixelArray, 0);
            return $image;
        } else {
            $originalImmutableImage = $image;
            $originalImageData = ($originalImage->getImage_0())->getImageData_0();
            $halfWidthDelta = \JR::idiv((\JR::i32($newWidth - $originalImage->getWidth_0())), 2);
            $halfHeightDelta = \JR::idiv((\JR::i32($newHeight - $originalImage->getHeight_0())), 2);
            $originalPixelArray = \JR::newArray(\JR::i32($originalImage->getWidth_0() * $originalImage->getHeight_0()), 0);
            $newPixelArray = \JR::newArray(\JR::i32($image->getWidth_0() * $image->getHeight_0()), 0);
            $width = $originalImage->getWidth_0();
            $height = $originalImage->getHeight_0();
            $i = 0;
            for (; ($i < $height); $i = \JR::i32($i + 1)) {
                $originalImageData->getPixels_5(0, $i, $width, $originalPixelArray, (\JR::i32($i * $width)));
            }
            $index = $halfWidthDelta;
            for (; ($index < $width); $index = \JR::i32($index + 1)) {
                $index2 = $halfHeightDelta;
                for (; ($index2 < $height); $index2 = \JR::i32($index2 + 1)) {
                    $newPixelArray[\JR::i32($index + (\JR::i32($index2 * $width)))] = $originalPixelArray[\JR::i32((\JR::i32($index - $halfWidthDelta)) + (\JR::i32((\JR::i32($index2 - $halfHeightDelta)) * $width)))];
                }
            }
            ($originalImmutableImage->getImage_0())->getImageData_0()->setPixels_5(0, 0, $image->getWidth_0(), $newPixelArray, 0);
            return $image;
        }
    }
}

\org\allbinary\media\image\ImageCopyUtil::jclinit();

