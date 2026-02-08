<?php
class Movie {
    private $id;
    private $title;
    private $description;
    private $duration;
    private $release_year;
    private $genre;
    private $director;
    private $created_at;
    private $updated_at;
 
    public function __construct ($title, $description, $duration, $release_year, $genre, $director, $created_at = null, $updated_at = null, $id = null) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->duration = $duration;
        $this->release_year = $release_year;
        $this->genre = $genre;
        $this->director = $director; 
        $this->created_at = $created_at;
        $this->update_at = $updated_at;
    }
    public function getId() { return $this->id;}
    public function getTitle() { return $this->title;}
    public function getDescription() { return $this->description;}
    public function getDuration() { return $this->duration;}
    public function getRelease_year() { return $this->getRelease_year;}
    public function getGenre() { return $this->genre;}
    public function getDirector() { return $this->director;}
    public function getCreated_at() { return $this->created_at;}
    public function getUpdate_at() { return $this->update_at;}
}