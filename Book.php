<?php

class Book implements JsonSerializable
{
    private string $name;
    private string $authorName;
    private string $isbn;

    public function __construct(string $theName = '', string $theAuthor = '', string $isbn = '')
    {
        $this->setName($theName);
        $this->setAuthor($theAuthor);
        $this->setInternationalStandardBookNumber($isbn);
    }

    /**
     * get name of book
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Setting name for book object
     * @param string $name
     * @return this book name
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Get author name
     * @return string
     */
    public function getAuthor(): string
    {
        return $this->authorName;
    }

    /**
     * Set author name
     * @param string $authorName
     * @return this author name
     */
    public function setAuthor(string $authorName): self
    {
        $this->authorName = $authorName;
        return $this;
    }

    /**
     * Get ISBN
     * @return string
     */
    public function getInternationalStandardBookNumber(): string
    {
        return $this->isbn;
    }

    /**
     * Set ISBN
     * @param string $isbn
     * @return this ISBN
     */
    public function setInternationalStandardBookNumber(string $isbn): self
    {
        $this->isbn = $isbn;
        return $this;
    }

    /**
     * @param $bookData
     *  an associative array of book data for example
     *      [
     *          'name' => 'The Lightning Theif',
     *          'authorName' => 'Rick Riodan',
     *          'isbn' => '9781423121701'
     *      ]
     * @return book
     */
    public function fill(array $bookData): Book
{
    if (isset($bookData['name']))       
        { 
            $this->setName($bookData['name']); 
        }
    if (isset($bookData['authorName'])) 
        { 
            $this->setAuthor($bookData['authorName']);
        }
    if (isset($bookData['isbn']))       
        { 
            $this->setInternationalStandardBookNumber($bookData['isbn']); 
        }
    return $this;
}

    /**
     * Called by json_encode().
     * @return array
     */
    public function jsonSerialize(): array
    {
        return
        [
            'name' => $this->getName(),
            'authorName' => $this->getAuthor(),
            'isbn' => $this->getInternationalStandardBookNumber(),
        ];
    }

}
