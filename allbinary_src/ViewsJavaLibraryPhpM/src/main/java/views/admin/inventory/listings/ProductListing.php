<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\listings;

class ProductListing extends \java\lang\Object_ implements \views\admin\inventory\listings\ProductListingInterface {
    public $logUtil = null;
    public $directory = null;
    public $basicItemData = null;
    public $storeFronts = null;
    public $staticPages = null;
    public $inventory = null;
    public $searchRequest = null;
    public $INVENTORY = null;
    public static $jci_ProductListing = false;

    public static function jclinit() {
        if (self::$jci_ProductListing) {
            return;
        }
        self::$jci_ProductListing = true;
    }

    public function initFields_ProductListing() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->INVENTORY = '.InventoryView';
        return $this;
    }
    public function jinit_ProductListing_1($searchRequest) {
        $this->jinit_Object_0();
        $this->initFields_ProductListing();
        $this->searchRequest = $searchRequest;
        $this->storeFronts = (new \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntity())->jinit_StoreFrontsEntity_0();
        $this->staticPages = (new \org\allbinary\data\tables\staticpages\StaticPagesEntity())->jinit_StaticPagesEntity_0();
        $this->inventory = (new \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntity())->jinit_InventoryEntity_0();
        return $this;
    }
    public function getHashSet_1($storeFront) {
        $inventoryColumnUtil = \views\generic\inventory\InventoryColumnUtil::getInstance_0();
        $keywords = $inventoryColumnUtil->getColumnWhereLike_3($this->inventory, $storeFront->getCategoryPath_0(), $this->basicItemData->KEYWORDS);
        $subStoreVector = $storeFront->getSubStores_0();
        $size = $subStoreVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $subStore = $subStoreVector->get_1($index);
            $substoreKeywords = $inventoryColumnUtil->getColumnWhereLike_3($this->inventory, (\JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR) . \JR::s($subStore)), $this->basicItemData->CATEGORY);
            $keywords->addAllList_1($substoreKeywords);
        }
        $uniqueTokens = (new \org\allbinary\logic\string\tokens\UniqueTokens())->jinit_UniqueTokens_0();
        $keywordHashSet = $uniqueTokens->getWhithoutDashesAndSkipNumberOnlyTokens_1($keywords);
        return $keywordHashSet;
    }
    public function savePage_2($file, $data) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STATICPAGEGENERATIONLOGGING)) {
            $this->logUtil->putF_3(('Creating File: ' . \JR::s($file)), $this, 'generateAll()');
        }
        $newFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($file);
        if ($newFile->exists_0()) {
            $newFile->delete_0();
        }
        $newFile->createNewFile_0();
        if ($newFile->exists_0()) {
            $idOutData = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($newFile);
            $idOutData->writeBytes_1($data);
            $idOutData->flush_0();
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($idOutData);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STATICPAGEGENERATIONLOGGING)) {
                $this->logUtil->putF_3(('Wrote Total Bytes: ' . ($newFile->length_0())), $this, 'generateAll()');
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Could Not Create: ' . \JR::s($file))));
        }
    }
    public function create_4($keywordData, $keywordFilenameHashMap, $vector, $staticPath) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $hashMap = \org\allbinary\logic\string\SpecialCharacterUtil::getHashMap_0();
        $hashMap->put_2(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $pageName = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_1($hashMap)->all_1($keywordData);
        $searchParams = $this->searchRequest->getParams_0();
        $searchParams->add_2($this->basicItemData->KEYWORDS, $keywordData);
        $searchParams->setStartPage_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->searchRequest->setParams_1($searchParams);
        $this->searchRequest->setFileBaseName_1($pageName);
        $abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        $inventorySearchUtil = \views\generic\inventory\InventorySearchUtil::getInstance_0();
        $productListingPages = $inventorySearchUtil->search_3($abeClientInformation, $this->searchRequest, $vector);
        $index = 0;
        for (; ($index < \count($productListingPages)); $index = \JR::i32($index + 1)) {
            if (($productListingPages[$index] === null)) {
                break;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STATICPAGEGENERATIONLOGGING)) {
                $this->logUtil->putF_3(('Saving Listing: ' . ($index)), $this, 'generateAll()');
            }
            $indexStr = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if (($index > 0)) {
                $indexStr = \JN::toString_0(\JR::box('Integer', $index));
            }
            $keywordFilenameHashMap->put_2($keywordData, (\JR::s($pageName) . \JR::s($indexStr)));
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($staticPath->toString_0());
            $stringBuffer->append_1($pageName);
            $stringBuffer->append_1($indexStr);
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
            $stringBuffer->append_1(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->DEFAULT);
            $file = $stringBuffer->toString_0();
            if ((!$this->directory->create_1($staticPath))) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Could Not Create Directory: ' . \JR::str($staticPath))));
            }
            $this->savePage_2($file, $productListingPages[$index]);
        }
    }
    public function addStaticPageInfoToDatabase_2($storeFront, $keywordFilenameHashMap) {
        $keywordHashSet = $keywordFilenameHashMap->keySet_0();
        $keywordArray = $keywordHashSet->toArray_0();
        $size = \count($keywordArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $insertVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $keywordData = $keywordArray[$index];
            $fileName = $keywordFilenameHashMap->get_1($keywordData);
            $insertVector->add_1($storeFront->getName_0());
            $insertVector->add_1($keywordData);
            $insertVector->add_1($fileName);
            $this->staticPages->insert_1($insertVector);
        }
    }
    public function generateAll_0() {
        try {
            $storeFront = $this->searchRequest->getStoreFront_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
            $stringBuffer->append_1($storeFront->getName_0());
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $stringBuffer->append_1($storeFront->getStaticPath_0());
            $staticPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STATICPAGEGENERATIONLOGGING)) {
                $this->logUtil->putF_3(('Store Static Pages Path: ' . \JR::str($staticPath)), $this, 'generateAll()');
            }
            $keywordHashSet = $this->getHashSet_1($storeFront);
            $keywordArray = $keywordHashSet->toArray_0();
            $size = \count($keywordArray);
            $keywordFilenameHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            if (($size == 0)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1('Products For ');
                $stringBuffer->append_1($storeFront->getName_0());
                $stringBuffer->append_1(' Store Not Found');
                return $stringBuffer->toString_0();
            }
            $inventorySearchUtil = \views\generic\inventory\InventorySearchUtil::getInstance_0();
            $vector = $inventorySearchUtil->getBasicItemIdColumn_1($this->searchRequest);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $keywordData = $keywordArray[$index];
                if ((\JS::length_0($keywordData) > 1)) {
                    $this->create_4($keywordData, $keywordFilenameHashMap, $vector, $staticPath);
                }
            }
            $this->addStaticPageInfoToDatabase_2($storeFront, $keywordFilenameHashMap);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1('Static Files Generated Successfully For ');
            $stringBuffer->append_1($storeFront->getName_0());
            $stringBuffer->append_1(' it used packages ');
            $stringBuffer->append_1($storeFront->getPackageLocation_0());
            $stringBuffer->append_1($this->INVENTORY);
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN82642) {
            $jcN82642 = \JR::caught($jxN82642);
            if (($jcN82642 instanceof \java\lang\Exception)) {
                $e = $jcN82642;
            throw \JR::t($e);
            } else {
                throw $jxN82642;
            }
        }
    }
    public function generateAll_1($storeName) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (($storeName !== null)) {
                if ((\JS::compareTo_1($storeName, \org\allbinary\globals\GLOBALS2::$GENERATEALLSTORES) != 0)) {
                    $this->searchRequest->setStoreFront_1($this->storeFronts->getStoreFrontInterface_1($storeName));
                    $stringBuffer->append_1($this->generateAll_0());
                    $stringBuffer->append_1('<br />');
                } else {
                    $storeFrontVector = $this->storeFronts->getStoreFrontNames_0();
                    $size = $storeFrontVector->size_0();
                    $index = 0;
                    for (; ($index < $size); $index = \JR::i32($index + 1)) {
                        $storeName = $storeFrontVector->get_1($index);
                        $this->searchRequest->setStoreFront_1($this->storeFronts->getStoreFrontInterface_1($storeName));
                        $stringBuffer->append_1($this->generateAll_0());
                        $stringBuffer->append_1('<br />');
                    }
                }
            } else {
                return 'Generation Failed No Store Specified<br/>';
            }
            $stringBuffer->append_1('All Static Pages Generated<br/>');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN84202) {
            $jcN84202 = \JR::caught($jxN84202);
            if (($jcN84202 instanceof \java\lang\Exception)) {
                $e = $jcN84202;
            throw \JR::t($e);
            } else {
                throw $jxN84202;
            }
        }
    }
}

\views\admin\inventory\listings\ProductListing::jclinit();

