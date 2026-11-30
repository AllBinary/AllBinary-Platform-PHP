<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class StaticPathGenerator extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\pathfinding\PathGeneratorInterface {
    public $logUtil = null;
    public $basicArrayListUtil = null;
    public static $jci_StaticPathGenerator = false;

    public static function jclinit() {
        if (self::$jci_StaticPathGenerator) {
            return;
        }
        self::$jci_StaticPathGenerator = true;
    }

    public function initFields_StaticPathGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_StaticPathGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_StaticPathGenerator();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3('Using Static Path Finding', $this, \org\allbinary\string\CommonStrings::getInstance_0()->CONSTRUCTOR);
        return $this;
    }
    public function init_2($geographicMapInterface, $totalPaths) {
    }
    public function getGeographicMapCellPositionListFromBasicGeographicMapCellPositionList_2($geographicMapCellPositionFactory, $pathList) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $pathList->size_0();
        $basicGeographicMapCellPosition = null;
        $geographicMapCellPosition = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $basicGeographicMapCellPosition = $pathList->get_1($index);
            $geographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($basicGeographicMapCellPosition->getColumn_0(), $basicGeographicMapCellPosition->getRow_0());
            $list->add_1($geographicMapCellPosition);
        }
        return $list;
    }
    public function createList_4($geographicMapInterface, $geographicMapCellHistory, $pathFindingInfo, $totalPaths) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $pathCacheFactory = \org\allbinary\media\graphics\geography\pathfinding\PathCacheFactory::getInstance_0();
            $mapIdInteger = $geographicMapInterface->getAllBinaryTiledLayer_0()->getDataId_0();
            $list = $pathCacheFactory->getOrCreate_1($mapIdInteger);
            if ((\JR::same($list, $this->basicArrayListUtil->getImmutableInstance_0()))) {
                $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
                $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
                $id = \JR::i32(\org\allbinary\media\graphics\geography\map\PathData::getInstance_0()->OFFSET + \JN::intValue_0($mapIdInteger));
                $basicList = $pathCacheFactory->getOrCreate_1($smallIntegerSingletonFactory->getAt_1($id));
                $size = $basicList->size_0();
                $pathList = null;
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $pathList = $this->getGeographicMapCellPositionListFromBasicGeographicMapCellPositionList_2($geographicMapCellPositionFactory, $basicList->get_1($index));
                    $list->add_1($pathList);
                }
                $pathCacheFactory->add_2($mapIdInteger, $list);
                $pathCacheFactory->remove_1($smallIntegerSingletonFactory->getAt_1($id));
            }
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Using Cached Path(s): ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($list))->toString_0(), $this, $commonStrings->GET_INSTANCE);
            return $list;
        } catch (\Throwable $jxN71995) {
            $jcN71995 = \JR::caught($jxN71995);
            if (($jcN71995 instanceof \java\lang\Exception)) {
                $e = $jcN71995;
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            return (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            } else {
                throw $jxN71995;
            }
        }
    }
}

\org\allbinary\media\graphics\geography\pathfinding\StaticPathGenerator::jclinit();

