<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\media;

class MediaDataFactory extends \java\lang\Object_ {
    public $AVI = null;
    public $BMP = null;
    public $CEL = null;
    public $FITS = null;
    public $FLI = null;
    public $GBR = null;
    public $GIF = null;
    public $GIH = null;
    public $JPG = null;
    public $PIX = null;
    public $PNG = null;
    public $PNM = null;
    public $PSD = null;
    public $PSP = null;
    public $PS = null;
    public $SGI = null;
    public $SWF = null;
    public $TGA = null;
    public $TIFF = null;
    public $WMF = null;
    public static $jci_MediaDataFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MediaDataFactory) {
            return;
        }
        self::$jci_MediaDataFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\media\MediaDataFactory())->jinit_MediaDataFactory_0();
    }

    public function initFields_MediaDataFactory() {
        $this->AVI = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('avi');
        $this->BMP = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('bmp');
        $this->CEL = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('cel');
        $this->FITS = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('fits');
        $this->FLI = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('fli');
        $this->GBR = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('gbr');
        $this->GIF = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('gif');
        $this->GIH = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('gih');
        $this->JPG = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('jpg');
        $this->PIX = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('pix');
        $this->PNG = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('png');
        $this->PNM = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('pnm');
        $this->PSD = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('psd');
        $this->PSP = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('psp');
        $this->PS = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('ps');
        $this->SGI = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('SGI');
        $this->SWF = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('swf');
        $this->TGA = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('tga');
        $this->TIFF = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('tiff');
        $this->WMF = (new \org\allbinary\logic\visual\media\MediaData())->jinit_MediaData_1('wmf');
        return $this;
    }

    public function jinit_MediaDataFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MediaDataFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\media\MediaDataFactory::jclinit();

