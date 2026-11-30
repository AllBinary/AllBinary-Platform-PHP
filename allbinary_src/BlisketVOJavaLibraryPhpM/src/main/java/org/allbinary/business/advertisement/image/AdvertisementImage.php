<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\image;

class AdvertisementImage extends \java\lang\Object_ implements \org\allbinary\business\advertisement\image\AdvertisementImageInterface {
    public $imageFileName = null;
    public $imageUrl = null;
    public $constraint = null;
    public static $jci_AdvertisementImage = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementImage) {
            return;
        }
        self::$jci_AdvertisementImage = true;
    }

    public function initFields_AdvertisementImage() {
        return $this;
    }
    public function jinit_AdvertisementImage_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementImage();
        return $this;
    }
    public function getFileName_0() {
        return $this->imageFileName;
    }
    public function getUrl_0() {
        return $this->imageUrl;
    }
    public function getTwoDimensionalConstraint_0() {
        return $this->constraint;
    }
}

\org\allbinary\business\advertisement\image\AdvertisementImage::jclinit();

