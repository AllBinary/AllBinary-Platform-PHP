<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefronts;

class BasicStoreFront extends \java\lang\Object_ implements \org\allbinary\business\context\modules\storefronts\BasicStoreFrontInterface {
    public $name = null;
    public $userName = null;
    public $basketName = null;
    public $homeHostName = null;
    public $homeHostNamePath = null;
    public $hostName = null;
    public $hostNamePath = null;
    public $testHomeHostName = null;
    public $testHomeHostNamePath = null;
    public $testHostName = null;
    public $testHostNamePath = null;
    public $imagePath = null;
    public $staticPath = null;
    public $categoryPath = null;
    public $inventoryControl = null;
    public $subStores = null;
    public $tagLocation = null;
    public $packageLocation = null;
    public $ftp = null;
    public $ftpPath = null;
    public $ftpUserName = null;
    public $ftpPassword = null;
    public $testFtp = null;
    public $testFtpPath = null;
    public $testFtpUserName = null;
    public $testFtpPassword = null;
    public $timeCreated = null;
    public $lastModified = null;
    public static $jci_BasicStoreFront = false;

    public static function jclinit() {
        if (self::$jci_BasicStoreFront) {
            return;
        }
        self::$jci_BasicStoreFront = true;
    }

    public function initFields_BasicStoreFront() {
        return $this;
    }
    public function jinit_BasicStoreFront_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicStoreFront();
        return $this;
    }
    public function jinit_BasicStoreFront_1($storeHashMap) {
        $this->jinit_Object_0();
        $this->initFields_BasicStoreFront();
        $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
        $this->name = $storeHashMap->get_1($storeFrontData->NAME);
        $this->userName = $storeHashMap->get_1(\org\allbinary\business\user\UserData::$USERNAME);
        $this->basketName = $storeHashMap->get_1($storeFrontData->NAME);
        $this->homeHostName = $storeHashMap->get_1($storeFrontData->HOMEHOSTNAME);
        $this->homeHostNamePath = $storeHashMap->get_1($storeFrontData->HOMEHOSTNAMEPATH);
        $this->hostName = $storeHashMap->get_1($storeFrontData->HOSTNAME);
        $this->hostNamePath = $storeHashMap->get_1($storeFrontData->HOSTNAMEPATH);
        $this->testHomeHostName = $storeHashMap->get_1($storeFrontData->TESTHOMEHOSTNAME);
        $this->testHomeHostNamePath = $storeHashMap->get_1($storeFrontData->TESTHOMEHOSTNAMEPATH);
        $this->testHostName = $storeHashMap->get_1($storeFrontData->TESTHOSTNAME);
        $this->testHostNamePath = $storeHashMap->get_1($storeFrontData->TESTHOSTNAMEPATH);
        $this->imagePath = $storeHashMap->get_1($storeFrontData->IMAGEPATH);
        $this->staticPath = $storeHashMap->get_1($storeFrontData->STATICPATH);
        $this->categoryPath = $storeHashMap->get_1($storeFrontData->CATEGORYPATH);
        $this->inventoryControl = $storeHashMap->get_1($storeFrontData->INVENTORYCONTROL);
        $this->subStores = $storeHashMap->get_1($storeFrontData->SUBSTORES);
        $this->tagLocation = $storeHashMap->get_1($storeFrontData->TAGLOCATION);
        $this->packageLocation = $storeHashMap->get_1($storeFrontData->PACKAGELOCATION);
        $this->ftp = $storeHashMap->get_1($storeFrontData->FTP);
        $this->ftpPath = $storeHashMap->get_1($storeFrontData->FTPPATH);
        $this->ftpUserName = $storeHashMap->get_1($storeFrontData->FTPUSERNAME);
        $this->ftpPassword = $storeHashMap->get_1($storeFrontData->FTPPASSWORD);
        $this->testFtp = $storeHashMap->get_1($storeFrontData->TESTFTP);
        $this->testFtpPath = $storeHashMap->get_1($storeFrontData->TESTFTPPATH);
        $this->testFtpUserName = $storeHashMap->get_1($storeFrontData->TESTFTPUSERNAME);
        $this->testFtpPassword = $storeHashMap->get_1($storeFrontData->TESTFTPPASSWORD);
        $this->timeCreated = $storeHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $this->lastModified = $storeHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
        return $this;
    }
    public function getTestHtmlPath_0() {
        return \JR::arith('PLUS', \org\allbinary\globals\URLGLOBALS::getTestHtmlPath_0(), $this->getCurrentHostNamePath_0());
    }
    public function getCurrentHostName_0() {
        $location = null;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHostName_0();
        } else {
            $location = $this->getHostName_0();
        }
        return $location;
    }
    public function getCurrentHostNamePath_0() {
        $location = null;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHostNamePath_0();
        } else {
            $location = $this->getHostNamePath_0();
        }
        return $location;
    }
    public function getCurrentHomeHostName_0() {
        $location = null;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHomeHostName_0();
        } else {
            $location = $this->getHomeHostName_0();
        }
        return $location;
    }
    public function getCurrentHomeHostNamePath_0() {
        $location = null;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHomeHostNamePath_0();
        } else {
            $location = $this->getHomeHostNamePath_0();
        }
        return $location;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function getBasketName_0() {
        return $this->basketName;
    }
    public function getHomeHostName_0() {
        return $this->homeHostName;
    }
    public function getHomeHostNamePath_0() {
        return $this->homeHostNamePath;
    }
    public function getHostName_0() {
        return $this->hostName;
    }
    public function getHostNamePath_0() {
        return $this->hostNamePath;
    }
    public function getTestHomeHostName_0() {
        return $this->testHomeHostName;
    }
    public function getTestHomeHostNamePath_0() {
        return $this->testHomeHostNamePath;
    }
    public function getTestHostName_0() {
        return $this->testHostName;
    }
    public function getTestHostNamePath_0() {
        return $this->testHostNamePath;
    }
    public function getStaticPath_0() {
        return $this->staticPath;
    }
    public function getCategoryPath_0() {
        return $this->categoryPath;
    }
    public function getInventoryControl_0() {
        return $this->inventoryControl;
    }
    public function getSubStores_0() {
        try {
            $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\string\CommonSeps::getInstance_0()->SEMICOLON);
            $subStoreVector = $tokenizer->getTokensFromString_2($this->subStores, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            return $subStoreVector;
        } catch (\Throwable $jxN72337) {
            $jcN72337 = \JR::caught($jxN72337);
            if (($jcN72337 instanceof \java\lang\Exception)) {
                $e = $jcN72337;
            throw \JR::t($e);
            } else {
                throw $jxN72337;
            }
        }
    }
    public function getTagLocation_0() {
        return $this->tagLocation;
    }
    public function getPackageLocation_0() {
        return $this->packageLocation;
    }
    public function getFtp_0() {
        return $this->ftp;
    }
    public function getFtpUserName_0() {
        return $this->ftpUserName;
    }
    public function getFtpPassword_0() {
        return $this->ftpPassword;
    }
    public function getTestFtp_0() {
        return $this->testFtp;
    }
    public function getTestFtpUserName_0() {
        return $this->testFtpUserName;
    }
    public function getTestFtpPassword_0() {
        return $this->testFtpPassword;
    }
    public function getFtpPath_0() {
        return $this->ftpPath;
    }
    public function getTestFtpPath_0() {
        return $this->testFtpPath;
    }
    public function getTimeCreated_0() {
        return $this->timeCreated;
    }
    public function getLastModified_0() {
        return $this->lastModified;
    }
}

\org\allbinary\business\context\modules\storefronts\BasicStoreFront::jclinit();

