<?php

namespace App\Service;

use App\Entity\CabinetNewsItem;
use App\Entity\CabinetNewsUserShow;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class CabinetNews
{
    const LANG_ALL = 'all';
    const LANG_NONE = 'none';

    function __construct(private EntityManagerInterface $entityManager)
    {

    }

    /**
     * Флаг, показывающий последние новосте
     * @param User $user
     * @return bool
     */
    public function last(User|UserInterface $user)
    {
        $lastNews = $this->entityManager->getRepository(CabinetNewsUserShow::class)->findOneBy(['user' => $user]);
        $lastNewsId = $lastNews?->getLastNew() ?? 0;
        try {
            $newLastId = $this->entityManager->createQueryBuilder()->from(CabinetNewsItem::class, 'cn')->select(
                ['cn.id']
            )
                ->where('cn.id > ' . $lastNewsId)->orderBy('cn.id', 'DESC')->setMaxResults(1)
                ->getQuery()->getSingleScalarResult() ?? null;
        } catch (\Throwable $e) {
            $newLastId = null;
        }

        if ($newLastId !== null) {
            if ($lastNews === null) {
                $lastNews = new CabinetNewsUserShow();
                $lastNews->setUser($user);
            }
            $lastNews->setLastNew($newLastId);
            $this->entityManager->persist($lastNews);
            $this->entityManager->flush();
            return true;
        }
        return false;
    }

    /**
     * Список новостей
     * @param string $lang
     * @param array $filter
     * @param int|null $page
     * @param int|null $size
     * @param array|null $select
     * @return float|int|mixed[]|string
     */
    public function list(string $lang = self::LANG_ALL, array $filter = [], ?int $page = null, ?int $size = null, ?array $select = null)
    {
        if ($select === null) {
            $select = ['cn.id', 'unix_timestamp(cn.added) as added', 'cn.image'];
        }
        if ($lang == self::LANG_ALL) {
            $select = array_merge($select, ['cn.text_ru', 'cn.title_ru', 'cn.title_en', 'cn.text_en', 'cn.title_ru as title']);
        } else {
            $select = array_merge($select, ['cn.title_'.$lang.' as title', 'cn.text_'.$lang.' as text']);
        }
        if ($lang == self::LANG_NONE) {
            $select = ['count(cn.id)'];
        }
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select($select)->from(CabinetNewsItem::class, 'cn');
        if (array_key_exists('query', $filter) && !empty(trim($filter['query'] ?? ''))) {
            $qb->where($qb->expr()->like('cn.text_ru', $qb->expr()->literal('%' . $filter['query'] . '%')))
            ->orWhere($qb->expr()->like('cn.text_en', $qb->expr()->literal('%' . $filter['query'] . '%')))
            ->orWhere($qb->expr()->like('cn.title_en', $qb->expr()->literal('%' . $filter['query'] . '%')))
            ->orWhere($qb->expr()->like('cn.title_ru', $qb->expr()->literal('%' . $filter['query'] . '%')));
        }
        if ($page === null) {
            $page = 0;
        } elseif ($page !== 0) {
            $page--;
        }
        if ($size === null) {
            $size = 25;
        }
        if ($lang == self::LANG_NONE) {
            $page = 0;
            $size = null;
        }
        $qb->setMaxResults($size)
            ->setFirstResult($page * $size);
        $qb->orderBy('cn.id', 'DESC');
        return $qb->getQuery()->getScalarResult();
    }

    /**
     * @param int|null $id
     * @param string $title_ru
     * @param string $title_en
     * @param string $text_ru
     * @param string $text_en
     * @param bool $importance
     * @return CabinetNewsItem|object|null
     */
    public function edit(?int $id, string $title_ru, string $title_en, string $text_ru, string $text_en, string $image)
    {
        if (!empty($id)) {
            $newsElement = $this->entityManager->getRepository(CabinetNewsItem::class)->find($id);
        } else {
            $newsElement = new CabinetNewsItem();
            $newsElement->setAdded(new \DateTime());
        }
        if ($newsElement === null) {
            return null;
        }
        $newsElement->setTextRu($text_ru)
            ->setTextEn($text_en)
            ->setTitleEn($title_en)
            ->setTitleRu($title_ru)
            ->setImage($image)
        ;

        $this->entityManager->persist($newsElement);
        $this->entityManager->flush();

        return $newsElement;
    }

    /**
     * @param string $title_ru
     * @param string $title_en
     * @param string $text_ru
     * @param string $text_en
     * @param bool $importance
     * @return CabinetNewsItem|object|null
     */
    public function add(string $title_ru, string $title_en, string $text_ru, string $text_en, string $image)
    {
        return $this->edit(0, $title_ru, $title_en, $text_ru, $text_en, $image);
    }

    public function remove(?int $id)
    {
        if (!empty($id)) {
            $newsElement = $this->entityManager->getRepository(CabinetNewsItem::class)->find($id);
        }
        if (($newsElement ?? null) === null) {
            return false;
        }

        $this->entityManager->remove($newsElement);
        $this->entityManager->flush();

        return true;
    }
}
