<?php

declare(strict_types=1);

namespace App\DTO;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class GeneralTaskCollectionDTO
{
    /** @param Collection<int, GeneralTaskDTO> $generalTasks
     * @param Collection<int, GeneralTaskDTO> $removedGeneralTasks
     * */
    public function __construct(
        public Collection $generalTasks = new ArrayCollection(),
        public Collection $removedGeneralTasks = new ArrayCollection()
    ) {
    }

    public function addGeneralTask(GeneralTaskDTO $generalTask): void
    {
        $this->generalTasks->add($generalTask);
    }

    public function removeGeneralTask(GeneralTaskDTO $generalTask): void
    {
        $this->generalTasks->removeElement($generalTask);
        $this->removedGeneralTasks->add($generalTask);
    }
}
