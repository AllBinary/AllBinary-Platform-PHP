<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\basket;

class Basket extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\inventory\basket\BasketInterface, \java\io\Serializable {
    public $items = null;
    public static $jci_Basket = false;

    public static function jclinit() {
        if (self::$jci_Basket) {
            return;
        }
        self::$jci_Basket = true;
    }

    public function initFields_Basket() {
        $this->items = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $this;
    }
    public function jinit_Basket_0() {
        $this->jinit_Object_0();
        $this->initFields_Basket();
        return $this;
    }
    public function addItem_2($id, $num) {
        if ($this->items->containsKey_1($id)) {
            $oldNumStr = \JR::newString($this->items->get_1($id));
            $oldNumInt = \java\lang\Integer::valueOf_1($oldNumStr);
            $numInt = \java\lang\Integer::valueOf_1($num);
            $newNumInt = \JR::box('Integer', \JR::i32(\JN::intValue_0($oldNumInt) + \JN::intValue_0($numInt)));
            $this->items->put_2($id, \JN::toString_0($newNumInt));
        } else {
            $this->items->put_2($id, $num);
        }
    }
    public function removeItem_1($id) {
        $this->items->remove_1($id);
    }
    public function adjustItem_2($id, $num) {
        if ((\JV::intValue_0(\java\lang\Integer::valueOf_1($num)) > 0)) {
            $this->items->put_2($id, $num);
        } else {
            $this->items->remove_1($id);
        }
    }
    public function getTotalWeight_0() {
        $itemsAndNumberInBasket = $this->getItems_0();
        $totalWeight = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
        if (($itemsAndNumberInBasket->size_0() > 0)) {
            $items = $itemsAndNumberInBasket->keySet_0();
            $product = null;
            $weightFloat = null;
            $itemArray = $items->toArray_0();
            $size = \count($itemArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $product = \JR::newString($itemArray[$index]);
                $weightFloat = \JR::box('Float', (new \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntity())->jinit_InventoryEntity_0()->getWeight_1($product));
                $weightFloat = \JR::box('Float', \JR::f32(\JN::floatValue_0($this->getNumberOf_1($product)) * \JN::floatValue_0($weightFloat)));
                $totalWeight->add_1(\JN::toString_0($weightFloat));
            }
        }
        return $totalWeight->toString_0();
    }
    public function getNumberOfItems_0() {
        return \JR::box('Integer', $this->items->size_0());
    }
    public function getIds_0() {
        $set = $this->items->keySet_0();
        return $set;
    }
    public function getItems_0() {
        return $this->items;
    }
    public function getNumberOf_1($product) {
        $numStr = $this->items->get_1($product);
        return \java\lang\Integer::valueOf_1($numStr);
    }
    public function getSubTotal_0() {
        $itemsAndNumberInBasket = $this->getItems_0();
        $subTotal = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
        if (($itemsAndNumberInBasket->size_0() > 0)) {
            $items = $itemsAndNumberInBasket->keySet_0();
            $inventoryEntityFactory = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0();
            $inventoryEntity = $inventoryEntityFactory->getInventoryEntityInstance_0();
            $itemArray = $items->toArray_0();
            $size = \count($itemArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $product = \JR::newString($itemArray[$index]);
                $itemInterface = $inventoryEntity->getItem_1($product);
                $productTotal = $itemInterface->getPrice_0();
                $productTotal->multiply_1(\JN::intValue_0($this->getNumberOf_1($product)));
                $subTotal->add_1($productTotal->toString_0());
            }
        }
        return $subTotal;
    }
}

\org\allbinary\business\user\commerce\inventory\basket\Basket::jclinit();

