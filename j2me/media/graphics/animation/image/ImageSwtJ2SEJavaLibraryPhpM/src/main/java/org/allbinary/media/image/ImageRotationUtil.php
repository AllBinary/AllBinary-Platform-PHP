<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageRotationUtil extends \java\lang\Object_ {
    public $imageSwtRotationUtil = null;
    public $features = null;
    public static $jci_ImageRotationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageRotationUtil) {
            return;
        }
        self::$jci_ImageRotationUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageRotationUtil())->jinit_ImageRotationUtil_0();
    }

    public function initFields_ImageRotationUtil() {
        $this->imageSwtRotationUtil = \org\allbinary\media\image\ImageSwtRotationUtil::getInstance_0();
        $this->features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageRotationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageRotationUtil();
        return $this;
    }
    public function rotateImage_3($originalImage, $image, $totalAngle) {
        $originalImage2 = $originalImage;
        if ($this->features->isFeature_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL)) {
            if (($image->getType_0() >= \org\allbinary\image\opengles\OpenGLESImage::$TYPE)) {
                $openGLESImage = \org\allbinary\media\image\SwtOpenGLESImageBridge::getOpenGLESImage_1($image);
                $openGLESImage->openGLESImageProperties->angle = $totalAngle;
                return;
            } else {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3(((('OpenGL but image is: ' . \JR::str($image)) . ' type: ') . ($image->getType_0())), $this, 'rotateImage');
            }
        }
        $originalSwtImage = ($originalImage2->getImage_0());
        $gc = null;
        $copySwtImage = null;
        if ($image->isMutable_0()) {
            $swtImage = $image;
            $copySwtImage = $swtImage->getImage_0();
            $gc = $swtImage->getGc_0();
            $this->imageSwtRotationUtil->rotateImage_4($originalSwtImage, $copySwtImage, $gc, $totalAngle);
        } else {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('No rotation for: ' . \JR::s($image->toString_0())), $this, 'rotateImage');
        }
    }
    public function createRotatedImage_2($originalImage, $rotationInDegrees) {
        return $originalImage;
    }
}

\org\allbinary\media\image\ImageRotationUtil::jclinit();

