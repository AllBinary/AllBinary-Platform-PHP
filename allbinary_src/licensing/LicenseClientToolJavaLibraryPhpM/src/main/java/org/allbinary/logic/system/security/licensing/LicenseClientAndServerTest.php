<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LicenseClientAndServerTest extends \java\lang\Object_ {
    public $logUtil = null;
    public $vector = null;
    public static $jci_LicenseClientAndServerTest = false;

    public static function jclinit() {
        if (self::$jci_LicenseClientAndServerTest) {
            return;
        }
        self::$jci_LicenseClientAndServerTest = true;
    }

    public function initFields_LicenseClientAndServerTest() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->vector = (new \org\allbinary\logic\system\security\licensing\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_LicenseClientAndServerTest_1($options) {
        $this->jinit_Object_0();
        $this->initFields_LicenseClientAndServerTest();
        \org\allbinary\business\init\LicenseInitInfoUtil::getInstance_0()->setFilePath_1((\JR::s(\org\allbinary\logic\system\security\licensing\PrintLicenseInitInfo::$PATH) . \JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH)));
        $index = 1;
        for (; ($index < \count($options)); $index = \JR::i32($index + 1)) {
            $this->vector->add_1($options[$index]);
        }
        if ((\count($options) < 2)) {
            $file = (new \java\io\File())->jinit_File_1((\JR::s(\org\allbinary\logic\system\security\licensing\PrintLicenseInitInfo::$PATH) . 'testlicenseservers.txt'));
            $reader = (new \java\io\FileReader())->jinit_FileReader_1($file);
            $lineNumberReader = (new \java\io\LineNumberReader())->jinit_LineNumberReader_1($reader);
            while ($lineNumberReader->ready_0()) {
                $this->vector->add_1($lineNumberReader->readLine_0());
            }
        }
        return $this;
    }
    public function test_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        try {
            $list = (new \org\allbinary\logic\system\security\licensing\BasicArrayListD())->jinit_BasicArrayListD_0();
            $TESTING = 'Testing with new licence:<br/>';
            $PROCESSING = 'Processing: <br/>';
            $END = '<br/>End<br/>';
            $RESULT = 'Test Result: ';
            $size = $this->vector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $stringBuffer->append_1($TESTING);
                $serverName = $this->vector->get_1($index);
                try {
                    $licenseInitInfo = (new \org\allbinary\business\init\LicenseInitInfo())->jinit_LicenseInitInfo_0();
                    $licenseInitInfo->addServer_1($serverName);
                    \org\allbinary\business\init\LicenseInitInfoUtil::getInstance_0()->write_1($licenseInitInfo);
                    $abeClientInformation = \org\allbinary\logic\system\security\licensing\AbeClientInformationInterfaceFactory::getInstance_0();
                    $xmlRpcAbeLicenseClient = (new \org\allbinary\logic\system\security\licensing\client\XmlRpcAbeLicenseRetrievalClient())->jinit_XmlRpcAbeLicenseRetrievalClient_1($abeClientInformation);
                    $abeLicenseInterface = $xmlRpcAbeLicenseClient->get_1(null);
                    if (($abeLicenseInterface !== null)) {
                        $stringBuffer->append_1($PROCESSING);
                        $stringBuffer->append_1($abeLicenseInterface->toString_0());
                    }
                    $stringBuffer->append_1($END);
                    $this->logUtil->putF_3((\JR::s($RESULT) . \JR::s($stringBuffer->toString_0())), $this, 'test');
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                } catch (\Throwable $jxN70427) {
                    $jcN70427 = \JR::caught($jxN70427);
                    if (($jcN70427 instanceof \java\lang\Exception)) {
                        $e = $jcN70427;
                    $list->add_1($serverName);
                    $this->logUtil->put_4(('Test Error: ' . \JR::s($stringBuffer->toString_0())), $this, 'test', $e);
                    } else {
                        throw $jxN70427;
                    }
                }
            }
            $this->logUtil->putF_3(((('Total Servers Failed: ' . ($list->size_0())) . ' Failed Servers: ') . \JR::s($list->toString_0())), $this, 'test');
        } catch (\Throwable $jxN70071) {
            $jcN70071 = \JR::caught($jxN70071);
            if (($jcN70071 instanceof \java\lang\Exception)) {
                $e = $jcN70071;
            $this->logUtil->put_4(('Test Error: ' . \JR::s($stringBuffer->toString_0())), $this, 'test', $e);
            } else {
                throw $jxN70071;
            }
        }
    }
    public static function main_1($args) {
        try {
            $licensingTest = (new \org\allbinary\logic\system\security\licensing\LicenseClientAndServerTest())->jinit_LicenseClientAndServerTest_1($args);
            $licensingTest->test_0();
        } catch (\Throwable $jxN71350) {
            $jcN71350 = \JR::caught($jxN71350);
            if (($jcN71350 instanceof \java\lang\Exception)) {
                $e = $jcN71350;
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $logUtil->put_4(\org\allbinary\string\CommonStrings::getInstance_0()->EXCEPTION, 'main()', 'main()', $e);
            } else {
                throw $jxN71350;
            }
        }
    }
}

\org\allbinary\logic\system\security\licensing\LicenseClientAndServerTest::jclinit();

