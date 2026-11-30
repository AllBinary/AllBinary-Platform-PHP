<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class PrintLicenseInitInfo extends \java\lang\Object_ {
    public static $jci_PrintLicenseInitInfo = false;
    public static $PATH = "G:\\mnt\\bc\\mydev\\work\\allbinary_src\\licensing\\data\\";

    public static function jclinit() {
        if (self::$jci_PrintLicenseInitInfo) {
            return;
        }
        self::$jci_PrintLicenseInitInfo = true;
    }

    public function initFields_PrintLicenseInitInfo() {
        return $this;
    }
    public function jinit_PrintLicenseInitInfo_1($options) {
        $this->jinit_Object_0();
        $this->initFields_PrintLicenseInitInfo();
        \org\allbinary\business\init\LicenseInitInfoUtil::getInstance_0()->setFilePath_1((\JR::s(self::$PATH) . \JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH)));
        return $this;
    }
    public function getLicenseInitInfo_0() {
        $licenseInitInfoUtil = \org\allbinary\business\init\LicenseInitInfoUtil::getInstance_0();
        if (\org\allbinary\logic\io\file\FileFactory::getInstance_0()->isFile_1($licenseInitInfoUtil->getFilePath_0())) {
            return $licenseInitInfoUtil->read_0();
        } else {
            \java\lang\System::$out->println_1(('No Licence File at: ' . \JR::s($licenseInitInfoUtil->getFilePath_0())));
            return (new \org\allbinary\business\init\LicenseInitInfo())->jinit_LicenseInitInfo_0();
        }
    }
    public function printInitInfo_0() {
        try {
            $licenseInitInfo = $this->getLicenseInitInfo_0();
            \java\lang\System::$out->println_1(('License ID: ' . \JR::s($licenseInitInfo->getLicenseId_0())));
            $list = $licenseInitInfo->getServerList_0();
            $size = $list->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                \java\lang\System::$out->println_1(('Lic Serv: ' . \JR::str($list->get_1($index))));
            }
        } catch (\Throwable $jxN68295) {
            $jcN68295 = \JR::caught($jxN68295);
            if (($jcN68295 instanceof \java\lang\Exception)) {
                $e = $jcN68295;
            \java\lang\System::$out->print_1(('Error: ' . \JR::str($e)));
            $e->printStackTrace_0();
            } else {
                throw $jxN68295;
            }
        }
    }
    public static function main_1($args) {
        $initInfo = (new \org\allbinary\logic\system\security\licensing\PrintLicenseInitInfo())->jinit_PrintLicenseInitInfo_1($args);
        $initInfo->printInitInfo_0();
    }
}

\org\allbinary\logic\system\security\licensing\PrintLicenseInitInfo::jclinit();

