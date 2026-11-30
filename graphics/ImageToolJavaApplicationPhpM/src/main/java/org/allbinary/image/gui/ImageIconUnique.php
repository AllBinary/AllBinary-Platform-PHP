<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\gui;

class ImageIconUnique extends \org\allbinary\image\gui\ImageIcon {
    public $id = 0;
    public static $jci_ImageIconUnique = false;

    public static function jclinit() {
        if (self::$jci_ImageIconUnique) {
            return;
        }
        self::$jci_ImageIconUnique = true;
    }

    public function initFields_ImageIconUnique() {
        return $this;
    }
    public function jinit_ImageIconUnique_2($bufferedImage, $index) {
        $this->jinit_ImageIcon_1($bufferedImage);
        $this->initFields_ImageIconUnique();
        $this->setId_1($index);
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function setId_1($id) {
        $this->id = $id;
    }
}

\org\allbinary\image\gui\ImageIconUnique::jclinit();

