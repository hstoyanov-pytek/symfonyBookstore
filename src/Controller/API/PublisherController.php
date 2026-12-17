<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\PublisherBuilder;
use App\Dto\API\PublisherDto;
use App\Entity\Publisher;
use App\Message\CreateEntity;
use App\Repository\PublisherRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/publisher')]
class PublisherController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly PublisherRepository $repository,
    ) {
    }
//
//     #[Route('/create', methods: ['POST'])]
//     public function create(
//         Request $request,
//     ): JsonResponse {
//         $this->validateRequest($request);
//
//         $errors = [];
//
//         $content = $this->deserialize($request->getContent(), PublisherAPIDto::class, 'json');
//
//         $publishers = [];
//
//         $dto = $content;
//         $this->validate($dto, $errors, ['create']);
//         if (count($errors) > 0) {
//             $message = [
//                 'Created' => 'Failed to create ' . $dto->getName(),
//                 'errors' => $errors
//             ];
//         } else {
//             $publisher = new PublisherBuilder($dto)->build();
//
//             // $this->dbService->insert($publisher);
//             $publishers[] = $publisher;
//
//             $message = [
//                 'publishers' => $publishers,
//                 'errors' => $errors
//             ];
//         }
//
//         $jsonContent = $this->serialize($message, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//     #[Route('/get', methods: ['GET'])]
//     public function getAll(
//     ): JsonResponse {
//         $publishers = $this->repository->findAll();
//         $jsonContent = $this->serialize($publishers, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//     #[Route('/get/{id}', methods: ['GET'])]
//     public function getById(
//         Publisher $publisher,
//     ): JsonResponse {
//             $jsonContent = $this->serialize($publisher, "json");
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//     #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
//     public function update(
//         Publisher $publisher,
//         Request $request,
//     ): JsonResponse {
//         if ('json' !== $request->getContentTypeFormat()) {
//             throw new BadRequestException('Unsupported content format');
//         }
//         $dto = $this->deserialize($request->getContent(), PublisherAPIDto::class, 'json');
//         $errors = [];
//         $publisherName = $publisher->getName();
//
//         $this->validate($dto, $errors, ['update']);
//         if (count($errors) > 0) {
//             $message = [
//                 'Updated' => 'Failed to update ' . $dto->getName(),
//                 'errors' => $errors
//             ];
//         } else {
//             $publisher->setName($dto->getName());
//             // $this->dbService->flush();
//
//             $message = [
//                 'Updated' => 'From ' . $publisherName . ' To ' . $dto->getName(),
//                 'errors' => $errors
//             ];
//         }
//
//         $jsonContent = $this->serialize($message, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//     #[Route('/delete/{id}', methods: ['DELETE'])]
//     public function delete(
//         Publisher $publisher,
//         Request $request,
//     ): JsonResponse {
//         $dto = new PublisherBuilder()->buildDTO($publisher);
//
//         $errors = [];
//         $message = [];
//         $this->validate($dto, $errors, ['delete']);
//
//         if (count($errors) > 0) {
//             $message = [
//                 'message' => $dto->getName() . " with id " . $dto->getId() .  " was not deleted. Error occurred",
//                 'errors' => $errors
//             ];
//         } else {
//             $message = [
//                 'message' => $dto->getName() . " was successfully deleted",
//                 'errors' => $errors
//             ];
//
//             // $this->dbService->softDelete($publisher);
//             // $this->dbService->flush();
//         }
//
//
//         $jsonContent = $this->serialize($message, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//     #[Route('/delete', methods: ['DELETE'])]
//     public function deleteBulk(
//         Request $request,
//     ): JsonResponse {
//         $content = $this->deserialize($request->getContent(), PublisherAPIDto::class . '[]', 'json');
//         $errors = [];
//         $publishers = [];
//
//         foreach ($content as $index => $dto) {
//             $validationErrors = [];
//
//             $this->validate($dto, $validationErrors, ['delete']);
//             if (count($validationErrors) > 0) {
//                 $errors[] = [
//                     'id' => $dto->getId(),
//                     'error' => $validationErrors,
//                 ];
//                 continue;
//             }
//             $publisher = $this->repository->findOneById($dto->getId());
//             $publishers[] = $publisher->getName();
//
//             // $this->dbService->softDelete($publisher);
//         }
//
//         // $this->dbService->flush();
//
//
//         $arrayToSerialize = [
//             'publisherDeleted' => $publishers,
//             'errors' => $errors
//         ];
//
//         $jsonContent = $this->serialize($arrayToSerialize, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }
//
//
//     #[Route('/update', methods: ['PUT', 'PATCH'])]
//     public function updateBulk(
//         Request $request,
//     ): JsonResponse {
//         if ('json' !== $request->getContentTypeFormat()) {
//             throw new BadRequestException('Unsupported content format');
//         }
//         $content = $this->deserialize($request->getContent(), PublisherAPIDto::class . '[]', 'json');
//         $errors = [];
//         $publishers = [];
//
//         foreach ($content as $index => $dto) {
//             $validationErrors = [];
//             $this->validate($dto, $validationErrors, ['update']);
//             if (count($validationErrors) > 0) {
//                 $errors[] = [
//                     'name' => $dto->getName(),
//                     'errors' => $validationErrors,
//                     'id' => $index
//                 ];
//                 continue;
//             }
//             $publisher = $this->repository->findOneById($dto->getId());
//             $publisher->setName($dto->getName());
//             $publishers[] = $publisher;
//         }
//
//         // $this->dbService->flush();
//
//         $arrayToSerialize = [
//             'publishers updated' => $publishers,
//             'errors' => $errors
//         ];
//
//         $jsonContent = $this->serialize($arrayToSerialize, 'json');
//
//         return JsonResponse::fromJsonString($jsonContent);
//     }

    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $contents = $this->deserialize($request->getContent(), PublisherDto::class . '[]', 'json');
        foreach($contents as $index => $dto)
        {
            $bus->dispatch(new CreateEntity($dto));
        }
        $data = $this->serialize("Sent", 'json');

        return JsonResponse::fromJsonString($data);
    }
}
