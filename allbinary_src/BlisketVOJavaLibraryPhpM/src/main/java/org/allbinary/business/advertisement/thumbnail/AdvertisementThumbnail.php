<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\thumbnail;

class AdvertisementThumbnail extends \java\lang\Object_ implements \org\allbinary\business\advertisement\thumbnail\AdvertisementThumbnailInterface {
    public $imageFileName = null;
    public $imageUrl = null;
    public $constraint = null;
    public static $jci_AdvertisementThumbnail = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementThumbnail) {
            return;
        }
        self::$jci_AdvertisementThumbnail = true;
    }

    public function initFields_AdvertisementThumbnail() {
        return $this;
    }
    public function jinit_AdvertisementThumbnail_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementThumbnail();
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

\org\allbinary\business\advertisement\thumbnail\AdvertisementThumbnail::jclinit();

