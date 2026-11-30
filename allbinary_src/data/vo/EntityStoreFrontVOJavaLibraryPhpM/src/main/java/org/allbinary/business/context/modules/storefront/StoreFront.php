<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront;

class StoreFront extends \java\lang\Object_ implements \org\allbinary\business\context\modules\storefront\StoreFrontInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $directory = null;
    public $stringUtil = null;
    public $abPathUtil = null;
    public $name = null;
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
    public $contextConfigurationInterface = null;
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
    public $MINCHAR = 0;
    public $MINSTORENAMELENGTH = 0;
    public $MAXCHAR = 0;
    public $EMPTY_STRING = null;
    public $ONE_EMPTY_STRING_ARRAY = null;
    public static $jci_StoreFront = false;
    public static $RESOURCES = null;

    public static function jclinit() {
        if (self::$jci_StoreFront) {
            return;
        }
        self::$jci_StoreFront = true;
        self::$RESOURCES = (' Resources' . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
    }

    public function initFields_StoreFront() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->abPathUtil = \org\allbinary\logic\io\path\AbPathUtil::getInstance_0();
        $this->name = $this->stringUtil->EMPTY_STRING;
        $this->basketName = $this->stringUtil->EMPTY_STRING;
        $this->homeHostName = $this->stringUtil->EMPTY_STRING;
        $this->homeHostNamePath = $this->abPathUtil->NO_ABPATH;
        $this->hostName = $this->stringUtil->EMPTY_STRING;
        $this->hostNamePath = $this->abPathUtil->NO_ABPATH;
        $this->testHomeHostName = $this->stringUtil->EMPTY_STRING;
        $this->testHomeHostNamePath = $this->abPathUtil->NO_ABPATH;
        $this->testHostName = $this->stringUtil->EMPTY_STRING;
        $this->testHostNamePath = $this->abPathUtil->NO_ABPATH;
        $this->imagePath = $this->abPathUtil->NO_ABPATH;
        $this->staticPath = $this->abPathUtil->NO_ABPATH;
        $this->categoryPath = $this->abPathUtil->NO_ABPATH;
        $this->inventoryControl = $this->stringUtil->EMPTY_STRING;
        $this->subStores = $this->stringUtil->EMPTY_STRING;
        $this->tagLocation = $this->stringUtil->EMPTY_STRING;
        $this->packageLocation = $this->stringUtil->EMPTY_STRING;
        $this->ftp = $this->stringUtil->EMPTY_STRING;
        $this->ftpPath = $this->abPathUtil->NO_ABPATH;
        $this->ftpUserName = $this->stringUtil->EMPTY_STRING;
        $this->ftpPassword = $this->stringUtil->EMPTY_STRING;
        $this->testFtp = $this->stringUtil->EMPTY_STRING;
        $this->testFtpPath = $this->abPathUtil->NO_ABPATH;
        $this->testFtpUserName = $this->stringUtil->EMPTY_STRING;
        $this->testFtpPassword = $this->stringUtil->EMPTY_STRING;
        $this->timeCreated = $this->stringUtil->EMPTY_STRING;
        $this->lastModified = $this->stringUtil->EMPTY_STRING;
        $this->MINCHAR = 0;
        $this->MINSTORENAMELENGTH = 1;
        $this->MAXCHAR = 255;
        $this->EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->ONE_EMPTY_STRING_ARRAY = \org\allbinary\logic\string\StringUtil::getInstance_0()->ONE_EMPTY_STRING_ARRAY;
        return $this;
    }
    public function jinit_StoreFront_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFront();
        $this->contextConfigurationInterface = (new \org\allbinary\business\context\configuration\ContextConfiguration())->jinit_ContextConfiguration_0();
        return $this;
    }
    public function jinit_StoreFront_1_HttpServletRequest($request) {
        $this->jinit_Object_0();
        $this->initFields_StoreFront();
        $this->getFormData_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($request)->toHashMap_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3('TWB- needs update for adding and updating context configuration - currently defaults to admin context config', $this, 'StoreFront');
        }
        $this->setContextConfigurationInterface_1(\org\allbinary\business\context\configuration\ContextConfigurationInterfaceFactory::getInstance_0()->getInstance_1('Admin'));
        return $this;
    }
    public function jinit_StoreFront_1_HashMap($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_StoreFront();
        $this->getFormData_1($hashMap);
        $domDocumentString = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->CONFIGURATION);
        if (($domDocumentString === null)) {
            $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($domDocumentString);
            $this->setContextConfigurationInterface_1(\org\allbinary\business\context\configuration\ContextConfigurationInterfaceFactory::getInstance_0()->getInstance_1($document));
        }
        return $this;
    }
    public function isColumn_1($columnName) {
        if (((\JS::compareTo_1($columnName, \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME) == 0) || (\JS::compareTo_1($columnName, \org\allbinary\business\user\UserData::$MAINEMAIL) == 0))) {
            return true;
        } else {
            return false;
        }
    }
    public function createPath_2($key, $hashMap) {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->create_3($this->EMPTY_STRING, $key, $hashMap), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function createPath_3($append, $key, $hashMap) {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->create_3($append, $key, $hashMap), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function get_2($key, $hashMap) {
        return $this->create_3($this->EMPTY_STRING, $key, $hashMap);
    }
    public function create_3($append, $key, $hashMap) {
        $path = $hashMap->get_1($key);
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($path)) {
            return $this->EMPTY_STRING;
        } else {
            if ($this->isColumn_1($path)) {
                return (\JR::str($hashMap->get_1($path)) . \JR::s($append));
            } else {
                return $path;
            }
        }
    }
    public function getFormData_1($storeHashMap) {
        $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
        $this->name = $storeHashMap->get_1($storeFrontData->NAME);
        $this->basketName = $storeHashMap->get_1($storeFrontData->NAME);
        $this->homeHostName = $storeHashMap->get_1($storeFrontData->HOMEHOSTNAME);
        $this->homeHostNamePath = $this->createPath_2($storeFrontData->HOMEHOSTNAMEPATH, $storeHashMap);
        $this->hostName = $storeHashMap->get_1($storeFrontData->HOSTNAME);
        $this->hostNamePath = $this->createPath_2($storeFrontData->HOSTNAMEPATH, $storeHashMap);
        $this->testHomeHostName = $storeHashMap->get_1($storeFrontData->TESTHOMEHOSTNAME);
        $this->testHomeHostNamePath = $this->createPath_2($storeFrontData->TESTHOMEHOSTNAMEPATH, $storeHashMap);
        $this->testHostName = $storeHashMap->get_1($storeFrontData->TESTHOSTNAME);
        $this->testHostNamePath = $this->createPath_2($storeFrontData->TESTHOSTNAMEPATH, $storeHashMap);
        $this->imagePath = $this->createPath_3(self::$RESOURCES, $storeFrontData->IMAGEPATH, $storeHashMap);
        $this->staticPath = $this->createPath_3((' Products' . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR)), $storeFrontData->STATICPATH, $storeHashMap);
        $this->categoryPath = $this->createPath_3(self::$RESOURCES, $storeFrontData->CATEGORYPATH, $storeHashMap);
        $this->inventoryControl = $storeHashMap->get_1($storeFrontData->INVENTORYCONTROL);
        $this->subStores = $storeHashMap->get_1($storeFrontData->SUBSTORES);
        $this->tagLocation = $storeHashMap->get_1($storeFrontData->TAGLOCATION);
        $this->packageLocation = $storeHashMap->get_1($storeFrontData->PACKAGELOCATION);
        $this->ftp = $storeHashMap->get_1($storeFrontData->FTP);
        $this->ftpPath = $this->createPath_2($storeFrontData->FTPPATH, $storeHashMap);
        $this->ftpUserName = $storeHashMap->get_1($storeFrontData->FTPUSERNAME);
        $this->ftpPassword = $storeHashMap->get_1($storeFrontData->FTPPASSWORD);
        $this->testFtp = $storeHashMap->get_1($storeFrontData->TESTFTP);
        $this->testFtpPath = $this->createPath_2($storeFrontData->TESTFTPPATH, $storeHashMap);
        $this->testFtpUserName = $storeHashMap->get_1($storeFrontData->TESTFTPUSERNAME);
        $this->testFtpPassword = $storeHashMap->get_1($storeFrontData->TESTFTPPASSWORD);
        $this->timeCreated = $storeHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $this->lastModified = $storeHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
    }
    public function isNameValid_0() {
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->name, $this->MINSTORENAMELENGTH, $this->MAXCHAR))) {
            return false;
        } else {
            $isEscapedCharactersContained = false;
            $storeNameEscaped = \org\apache\commons\lang3\StringEscapeUtils::escapeHtml3_1($this->name);
            if ((\JS::compareTo_1($this->name, $storeNameEscaped) != 0)) {
                $isEscapedCharactersContained = true;
            }
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            $isSpacesContained = false;
            if ($stringValidationUtil->containsSpaces_1($this->name)) {
                $isSpacesContained = true;
            }
            if (($isSpacesContained || $isEscapedCharactersContained)) {
                $hashMap = \org\allbinary\logic\string\SpecialCharacterUtil::getHashMap_0();
                $hashMap->put_2(\JR::arr([\org\allbinary\string\CommonSeps::getInstance_0()->SPACE]), $this->ONE_EMPTY_STRING_ARRAY);
                $this->name = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_1($hashMap)->all_1($this->name);
            }
        }
        return true;
    }
    public function isValid_0() {
        $valid = true;
        $valid = $this->isNameValid_0();
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ((!$stringValidationUtil->isValidRequired_3($this->basketName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->homeHostName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->homeHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->hostName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->hostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testHomeHostName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testHomeHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testHostName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->imagePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->staticPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->categoryPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->inventoryControl, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->subStores, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->tagLocation, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidRequired_3($this->packageLocation, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->ftp, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpUserName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpPassword, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtp, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpUserName, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpPassword, $this->MINCHAR, $this->MAXCHAR))) {
            $valid = false;
        }
        if ((\JN::booleanValue_0($valid) == true)) {
            return true;
        } else {
            return false;
        }
    }
    public function nameValidationInfo_0() {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if ((!$stringValidationUtil->isValidRequired_3($this->name, $this->MINCHAR, $this->MAXCHAR))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Name is invalid. Must be < ');
            $stringBuffer->appendint_1($this->MAXCHAR);
            $stringBuffer->append_1(' and > 0 characters.<br>');
            return $stringBuffer->toString_0();
        }
        return $this->EMPTY_STRING;
    }
    public function validationInfo_0() {
        try {
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->nameValidationInfo_0());
            if ((!$stringValidationUtil->isValidRequired_3($this->basketName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1('Basket name is invalid. Must be < ');
                $stringBuffer->appendint_1($this->MAXCHAR);
                $stringBuffer->append_1(' and > 0 characters.<br>');
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->homeHostName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1('Home host name is invalid. Must be < ');
                $stringBuffer->appendint_1($this->MAXCHAR);
                $stringBuffer->append_1(' and > 0 characters.<br>');
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->homeHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1('Home host name path is invalid. Must be < ');
                $stringBuffer->appendint_1($this->MAXCHAR);
                $stringBuffer->append_1(' and > 0 characters.<br>');
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->hostName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1('Host name is invalid. Must be < ');
                $stringBuffer->appendint_1($this->MAXCHAR);
                $stringBuffer->append_1(' and > 0 characters.<br>');
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->hostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1('Host name path is invalid. Must be < ');
                $stringBuffer->appendint_1($this->MAXCHAR);
                $stringBuffer->append_1(' and > 0 characters.<br>');
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testHomeHostName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test home host name is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testHomeHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test home host name path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testHostName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test host name is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testHostNamePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test host name path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->imagePath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Image path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->staticPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Static path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->categoryPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Category path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->inventoryControl, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Inventory control is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->subStores, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Sub stores is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->tagLocation, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Tag location is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->packageLocation, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Package location is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->ftp, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Ftp is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Ftp path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpUserName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Ftp username is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->ftpPassword, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Ftp password is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtp, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test ftp is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpPath->toString_0(), $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test ftp Path is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpUserName, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test ftp username is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            if ((!$stringValidationUtil->isValidNotRequired_3($this->testFtpPassword, $this->MINCHAR, $this->MAXCHAR))) {
                $stringBuffer->append_1((('Test ftp password is invalid. Must be < ' . ($this->MAXCHAR)) . ' and > 0 characters.<br>'));
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN84162) {
            $jcN84162 = \JR::caught($jxN84162);
            if (($jcN84162 instanceof \java\lang\Exception)) {
                $e = $jcN84162;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN84162;
            }
        }
    }
    public function getTestHtmlPath_0() {
        return \JR::arith('PLUS', \org\allbinary\globals\URLGLOBALS::getTestHtmlPath_0(), $this->getCurrentHostNamePath_0());
    }
    public function getCurrentHostName_0() {
        $location = $this->EMPTY_STRING;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHostName_0();
        } else {
            $location = $this->getHostName_0();
        }
        return $location;
    }
    public function getCurrentHostNamePath_0() {
        $location = $this->EMPTY_STRING;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHostNamePath_0();
        } else {
            $location = $this->getHostNamePath_0();
        }
        return $location;
    }
    public function getCurrentHomeHostName_0() {
        $location = $this->EMPTY_STRING;
        if (\org\allbinary\globals\URLGLOBALS::isTestingMode_0()) {
            $location = $this->getTestHomeHostName_0();
        } else {
            $location = $this->getHomeHostName_0();
        }
        return $location;
    }
    public function getCurrentHomeHostNamePath_0() {
        $location = $this->EMPTY_STRING;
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
    public function getBasketName_0() {
        return $this->basketName;
    }
    public function getHomeHostName_0() {
        return $this->homeHostName;
    }
    public function getHomeHostNamePath_0() {
        return $this->homeHostNamePath->toString_0();
    }
    public function getHostName_0() {
        return $this->hostName;
    }
    public function getHostNamePath_0() {
        return $this->hostNamePath->toString_0();
    }
    public function getTestHomeHostName_0() {
        return $this->testHomeHostName;
    }
    public function getTestHomeHostNamePath_0() {
        return $this->testHomeHostNamePath->toString_0();
    }
    public function getTestHostName_0() {
        return $this->testHostName;
    }
    public function getTestHostNamePath_0() {
        return $this->testHostNamePath->toString_0();
    }
    public function getStaticPath_0() {
        return $this->staticPath->toString_0();
    }
    public function getCategoryPath_0() {
        return $this->categoryPath->toString_0();
    }
    public function getInventoryControl_0() {
        return $this->inventoryControl;
    }
    public function getSubStores_0() {
        try {
            $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\string\CommonSeps::getInstance_0()->SEMICOLON);
            $subStoreVector = $tokenizer->getTokensFromString_2($this->subStores, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            return $subStoreVector;
        } catch (\Throwable $jxN89069) {
            $jcN89069 = \JR::caught($jxN89069);
            if (($jcN89069 instanceof \java\lang\Exception)) {
                $e = $jcN89069;
            throw \JR::t($e);
            } else {
                throw $jxN89069;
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
        return $this->ftpPath->toString_0();
    }
    public function getTestFtpPath_0() {
        return $this->testFtpPath->toString_0();
    }
    public function getTimeCreated_0() {
        return $this->timeCreated;
    }
    public function getLastModified_0() {
        return $this->lastModified;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setBasketName_1($value) {
        $this->basketName = $value;
    }
    public function setHomeHostName_1($value) {
        $this->homeHostName = $value;
    }
    public function setHomeHostNamePath_1($value) {
        $this->homeHostNamePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setHostName_1($value) {
        $this->hostName = $value;
    }
    public function setHostNamePath_1($value) {
        $this->hostNamePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setTestHomeHostName_1($value) {
        $this->testHomeHostName = $value;
    }
    public function setTestHomeHostNamePath_1($value) {
        $this->testHomeHostNamePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setTestHostName_1($value) {
        $this->testHostName = $value;
    }
    public function setTestHostNamePath_1($value) {
        $this->testHostNamePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setImagePath_1($value) {
        $this->imagePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setStaticPath_1($value) {
        $this->staticPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setCategoryPath_1($value) {
        $this->categoryPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setSubStores_1($value) {
        $this->subStores = $value;
    }
    public function setTagLocation_1($value) {
        $this->tagLocation = $value;
    }
    public function setPackageLocation_1($value) {
        $this->packageLocation = $value;
    }
    public function setInventoryControl_1($value) {
        $this->inventoryControl = $value;
    }
    public function getPackageLocation_1($value) {
        $this->packageLocation = $value;
    }
    public function setFtp_1($value) {
        $this->ftp = $value;
    }
    public function setFtpUserName_1($value) {
        $this->ftpUserName = $value;
    }
    public function setFtpPassword_1($value) {
        $this->ftpPassword = $value;
    }
    public function setTestFtp_1($value) {
        $this->testFtp = $value;
    }
    public function setTestFtpUserName_1($value) {
        $this->testFtpUserName = $value;
    }
    public function setTestFtpPassword_1($value) {
        $this->testFtpPassword = $value;
    }
    public function setTimeCreated_1($value) {
        $this->timeCreated = $value;
    }
    public function setLastModified_1($value) {
        $this->lastModified = $value;
    }
    public function setFtpPath_1($value) {
        $this->ftpPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function setTestFtpPath_1($value) {
        $this->testFtpPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function createDirectories_0() {
        $storeAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::str($this->getCurrentHomeHostNamePath_0())), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        if ((!$this->directory->create_1($storeAbPath))) {
            return false;
        }
        if ((!$this->directory->create_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\JR::arith('PLUS', $storeAbPath, $this->getCategoryPath_0()), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)))) {
            return false;
        }
        if ((!$this->directory->create_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\JR::arith('PLUS', $storeAbPath, $this->getStaticPath_0()), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)))) {
            return false;
        }
        return true;
    }
    public function install_2($current, $total) {
        try {
            if ((!$this->createDirectories_0())) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to create store directories'));
            }
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
            $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
            $viewPath = $stringBuffer->toString_0();
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($viewPath);
            $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->INSTALLPATH);
            $fromDirectoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($viewPath);
            $stringBuffer->append_1('special');
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $fromSpecialDirectoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($viewPath);
            $stringBuffer->append_1($this->getName_0());
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $toDirectoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            if (($current == 0)) {
                if ((!$this->directory->create_1($toDirectoryAbPath))) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unable to create store view directory: ' . \JR::s($toDirectoryAbPath->toString_0()))));
                }
            }
            $viewTotal = \JR::idiv((\JR::i32($total * 85)), 100);
            $installTotal = \JR::idiv((\JR::i32($total * 93)), 100);
            if (($current < $viewTotal)) {
                $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($fromSpecialDirectoryAbPath);
                if ($file->isDirectory_0()) {
                    $halfViewTotal = \JR::idiv($viewTotal, 2);
                    if (($current < $halfViewTotal)) {
                        $this->installViews_4($fromSpecialDirectoryAbPath, $toDirectoryAbPath, $current, $halfViewTotal);
                    } else if (($current < $viewTotal)) {
                        $this->installViews_4($fromDirectoryAbPath, $toDirectoryAbPath, \JR::i32($current - $halfViewTotal), \JR::i32($viewTotal - $halfViewTotal));
                    }
                } else {
                    $this->installViews_4($fromDirectoryAbPath, $toDirectoryAbPath, $current, $viewTotal);
                }
            } else if (($current < $installTotal)) {
                $this->installResources_3($fromDirectoryAbPath, \JR::i32($current - $viewTotal), \JR::i32($installTotal - $viewTotal));
            } else {
                $this->installMedia_3($fromDirectoryAbPath, \JR::i32($current - $installTotal), \JR::i32($total - $installTotal));
            }
        } catch (\Throwable $jxN92854) {
            $jcN92854 = \JR::caught($jxN92854);
            if (($jcN92854 instanceof \java\lang\Exception)) {
                $e = $jcN92854;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'install()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN92854;
            }
        }
    }
    public function installViews_4($fromDirectoryAbPath, $toDirectoryAbPath, $current, $total) {
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copyDirectoryPortion_6($fromDirectoryAbPath, $toDirectoryAbPath, true, false, $current, $total);
    }
    public function installResources_3($fromDirectoryAbPath, $current, $total) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($fromDirectoryAbPath->toString_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1('Resources');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $installCategoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1($this->getCurrentHomeHostNamePath_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1($this->getCategoryPath_0());
        $categoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copyDirectoryPortion_6($installCategoryAbPath, $categoryAbPath, true, false, $current, $total);
    }
    public function installMedia_3($fromDirectoryAbPath, $current, $total) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($fromDirectoryAbPath->toString_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->TEMPLATEPATH);
        $stringBuffer->append_1('images');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $viewStoreImagesDirectoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $storeAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::str($this->getCurrentHomeHostNamePath_0())), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copyDirectoryPortion_6($viewStoreImagesDirectoryAbPath, $storeAbPath, true, false, $current, $total);
    }
    public function toVector_0() {
        $dataVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $dataVector->add_1($this->name);
        $dataVector->add_1($this->homeHostName);
        $dataVector->add_1($this->homeHostNamePath->toString_0());
        $dataVector->add_1($this->hostName);
        $dataVector->add_1($this->hostNamePath->toString_0());
        $dataVector->add_1($this->testHomeHostName);
        $dataVector->add_1($this->testHomeHostNamePath->toString_0());
        $dataVector->add_1($this->testHostName);
        $dataVector->add_1($this->testHostNamePath->toString_0());
        $dataVector->add_1($this->imagePath->toString_0());
        $dataVector->add_1($this->staticPath->toString_0());
        $dataVector->add_1($this->categoryPath->toString_0());
        $dataVector->add_1($this->inventoryControl);
        $contextConfigurationDomDocumentMapping = (new \org\allbinary\business\context\configuration\ContextConfigurationDomDocumentMapping())->jinit_ContextConfigurationDomDocumentMapping_1($this->getContextConfigurationInterface_0());
        $dataVector->add_1($contextConfigurationDomDocumentMapping->toDomDocumentString_0());
        $dataVector->add_1($this->subStores);
        $dataVector->add_1($this->tagLocation);
        $dataVector->add_1($this->packageLocation);
        $dataVector->add_1($this->ftp);
        $dataVector->add_1($this->ftpPath->toString_0());
        $dataVector->add_1($this->ftpUserName);
        $dataVector->add_1($this->ftpPassword);
        $dataVector->add_1($this->testFtp);
        $dataVector->add_1($this->testFtpPath->toString_0());
        $dataVector->add_1($this->testFtpUserName);
        $dataVector->add_1($this->testFtpPassword);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $dataVector->add_1($time);
        $dataVector->add_1($time);
        return $dataVector;
    }
    public function toHashMap_0() {
        $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
        $dataHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $dataHashMap->put_2($storeFrontData->NAME, $this->name);
        $dataHashMap->put_2($storeFrontData->HOMEHOSTNAME, $this->homeHostName);
        $dataHashMap->put_2($storeFrontData->HOMEHOSTNAMEPATH, $this->homeHostNamePath->toString_0());
        $dataHashMap->put_2($storeFrontData->HOSTNAME, $this->hostName);
        $dataHashMap->put_2($storeFrontData->HOSTNAMEPATH, $this->hostNamePath->toString_0());
        $dataHashMap->put_2($storeFrontData->TESTHOMEHOSTNAME, $this->testHomeHostName);
        $dataHashMap->put_2($storeFrontData->TESTHOMEHOSTNAMEPATH, $this->testHomeHostNamePath->toString_0());
        $dataHashMap->put_2($storeFrontData->TESTHOSTNAME, $this->testHostName);
        $dataHashMap->put_2($storeFrontData->TESTHOSTNAMEPATH, $this->testHostNamePath->toString_0());
        $dataHashMap->put_2($storeFrontData->IMAGEPATH, $this->imagePath->toString_0());
        $dataHashMap->put_2($storeFrontData->STATICPATH, $this->staticPath->toString_0());
        $dataHashMap->put_2($storeFrontData->CATEGORYPATH, $this->categoryPath->toString_0());
        $dataHashMap->put_2($storeFrontData->INVENTORYCONTROL, $this->inventoryControl);
        $contextConfigurationDomDocumentMapping = (new \org\allbinary\business\context\configuration\ContextConfigurationDomDocumentMapping())->jinit_ContextConfigurationDomDocumentMapping_1($this->getContextConfigurationInterface_0());
        $dataHashMap->put_2($storeFrontData->CONFIGURATION, $contextConfigurationDomDocumentMapping->toDomDocumentString_0());
        $dataHashMap->put_2($storeFrontData->SUBSTORES, $this->subStores);
        $dataHashMap->put_2($storeFrontData->TAGLOCATION, $this->tagLocation);
        $dataHashMap->put_2($storeFrontData->PACKAGELOCATION, $this->packageLocation);
        $dataHashMap->put_2($storeFrontData->FTP, $this->ftp);
        $dataHashMap->put_2($storeFrontData->FTPPATH, $this->ftpPath->toString_0());
        $dataHashMap->put_2($storeFrontData->FTPUSERNAME, $this->ftpUserName);
        $dataHashMap->put_2($storeFrontData->FTPPASSWORD, $this->ftpPassword);
        $dataHashMap->put_2($storeFrontData->TESTFTP, $this->testFtp);
        $dataHashMap->put_2($storeFrontData->TESTFTPPATH, $this->testFtpPath->toString_0());
        $dataHashMap->put_2($storeFrontData->TESTFTPUSERNAME, $this->testFtpUserName);
        $dataHashMap->put_2($storeFrontData->TESTFTPPASSWORD, $this->testFtpPassword);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $dataHashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $dataHashMap;
    }
    public function getKey_0() {
        return $this->getName_0();
    }
    public function getContextConfigurationInterface_0() {
        return $this->contextConfigurationInterface;
    }
    public function setContextConfigurationInterface_1($contextConfigurationInterface) {
        $this->contextConfigurationInterface = $contextConfigurationInterface;
    }
    public function jinit_StoreFront_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_StoreFront_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_StoreFront_1_HashMap($a1);
        }
        return $this->jinit_StoreFront_1_HttpServletRequest($a1);
    }
}

\org\allbinary\business\context\modules\storefront\StoreFront::jclinit();

