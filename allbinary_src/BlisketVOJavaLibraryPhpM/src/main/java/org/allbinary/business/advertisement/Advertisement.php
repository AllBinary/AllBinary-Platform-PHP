<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class Advertisement extends \java\lang\Object_ implements \org\allbinary\business\advertisement\AdvertisementInterface {
    public $artist = null;
    public $artistLink = null;
    public $title = null;
    public $dateAdded = null;
    public $directory = null;
    public $framedLink = null;
    public $rank = 0;
    public $listPrice = null;
    public $ourPrice = null;
    public $image = null;
    public $product = null;
    public $thumbnail = null;
    public $displayInBrowserContraintsInterface = null;
    public static $jci_Advertisement = false;

    public static function jclinit() {
        if (self::$jci_Advertisement) {
            return;
        }
        self::$jci_Advertisement = true;
    }

    public function initFields_Advertisement() {
        return $this;
    }
    public function jinit_Advertisement_0() {
        $this->jinit_Object_0();
        $this->initFields_Advertisement();
        $this->displayInBrowserContraintsInterface = null;
        return $this;
    }
    public function getArtist_0() {
        return $this->artist;
    }
    public function setArtist_1($artist) {
        $this->artist = $artist;
    }
    public function getArtistLink_0() {
        return $this->artistLink;
    }
    public function setArtistLink_1($artistLink) {
        $this->artistLink = $artistLink;
    }
    public function getTitle_0() {
        return $this->title;
    }
    public function setTitle_1($title) {
        $this->title = $title;
    }
    public function getDateAdded_0() {
        return $this->dateAdded;
    }
    public function setDateAdded_1($dateAdded) {
        $this->dateAdded = $dateAdded;
    }
    public function getDirectory_0() {
        return $this->directory;
    }
    public function setDirectory_1($directory) {
        $this->directory = $directory;
    }
    public function getFramedLink_0() {
        return $this->framedLink;
    }
    public function setFramedLink_1($framedLink) {
        $this->framedLink = $framedLink;
    }
    public function getListPrice_0() {
        return $this->listPrice;
    }
    public function setListPrice_1($listPrice) {
        $this->listPrice = $listPrice;
    }
    public function getOurPrice_0() {
        return $this->ourPrice;
    }
    public function setOurPrice_1($ourPrice) {
        $this->ourPrice = $ourPrice;
    }
    public function getRank_0() {
        return $this->rank;
    }
    public function setRank_1($rank) {
        $this->rank = $rank;
    }
    public function getImage_0() {
        return $this->image;
    }
    public function setImage_1($image) {
        $this->image = $image;
    }
    public function getProduct_0() {
        return $this->product;
    }
    public function setProduct_1($product) {
        $this->product = $product;
    }
    public function getThumbnail_0() {
        return $this->thumbnail;
    }
    public function setThumbnail_1($thumbnail) {
        $this->thumbnail = $thumbnail;
    }
    public function getDisplayInBrowserContraintsInterface_0() {
        return $this->displayInBrowserContraintsInterface;
    }
}

\org\allbinary\business\advertisement\Advertisement::jclinit();

