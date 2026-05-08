-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema real_estate_portal_db
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema real_estate_portal_db
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `real_estate_portal_db` DEFAULT CHARACTER SET utf8 ;
USE `real_estate_portal_db` ;

-- -----------------------------------------------------
-- Table `real_estate_portal_db`.`Users`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `real_estate_portal_db`.`Users` ;

CREATE TABLE IF NOT EXISTS `real_estate_portal_db`.`Users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(50) NOT NULL,
  `contact_info` VARCHAR(200) NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `user_type` ENUM('agent', 'buyer', 'renter') NOT NULL,
  UNIQUE INDEX `user_id_UNIQUE` (`user_id` ASC) VISIBLE,
  UNIQUE INDEX `user_name_UNIQUE` (`user_name` ASC) VISIBLE,
  PRIMARY KEY (`user_id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `real_estate_portal_db`.`Properties`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `real_estate_portal_db`.`Properties` ;

CREATE TABLE IF NOT EXISTS `real_estate_portal_db`.`Properties` (
  `property_id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `property_type` VARCHAR(50) NOT NULL,
  `address` VARCHAR(200) NOT NULL,
  `city_` VARCHAR(100) NOT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `status` ENUM('available', 'sold', 'rented') NOT NULL DEFAULT 'available',
  `agent_id` INT NOT NULL,
  PRIMARY KEY (`property_id`),
  UNIQUE INDEX `property_id_UNIQUE` (`property_id` ASC) VISIBLE,
  INDEX `agent_id_idx` (`agent_id` ASC) VISIBLE,
  CONSTRAINT `agent_id`
    FOREIGN KEY (`agent_id`)
    REFERENCES `real_estate_portal_db`.`Users` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `real_estate_portal_db`.`Inquiries`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `real_estate_portal_db`.`Inquiries` ;

CREATE TABLE IF NOT EXISTS `real_estate_portal_db`.`Inquiries` (
  `inquiry_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `inquiry_date` DATETIME NOT NULL,
  PRIMARY KEY (`inquiry_id`),
  UNIQUE INDEX `inquiry_id_UNIQUE` (`inquiry_id` ASC) VISIBLE,
  INDEX `user_id_idx` (`user_id` ASC) VISIBLE,
  INDEX `property_id_idx` (`property_id` ASC) VISIBLE,
  CONSTRAINT `fk_inquiries_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `real_estate_portal_db`.`Users` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_inquiries_properties`
    FOREIGN KEY (`property_id`)
    REFERENCES `real_estate_portal_db`.`Properties` (`property_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `real_estate_portal_db`.`Transactions`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `real_estate_portal_db`.`Transactions` ;

CREATE TABLE IF NOT EXISTS `real_estate_portal_db`.`Transactions` (
  `transaction_id` INT NOT NULL AUTO_INCREMENT COMMENT '\n',
  `property_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `transaction_type` ENUM('sale', 'rental') NOT NULL,
  `transaction_date` DATETIME NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`transaction_id`),
  UNIQUE INDEX `transaction_id_UNIQUE` (`transaction_id` ASC) VISIBLE,
  INDEX `property_id_idx` (`property_id` ASC) VISIBLE,
  INDEX `fk_transactions_users_idx` (`user_id` ASC) VISIBLE,
  CONSTRAINT `fk_transactions_properties`
    FOREIGN KEY (`property_id`)
    REFERENCES `real_estate_portal_db`.`Properties` (`property_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_transactions_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `real_estate_portal_db`.`Users` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `real_estate_portal_db`.`Favorites`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `real_estate_portal_db`.`Favorites` ;

CREATE TABLE IF NOT EXISTS `real_estate_portal_db`.`Favorites` (
  `favorite_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `saved_date` DATETIME NOT NULL,
  PRIMARY KEY (`favorite_id`),
  UNIQUE INDEX `favorite_id_UNIQUE` (`favorite_id` ASC) VISIBLE,
  INDEX `property_id_idx` (`property_id` ASC) VISIBLE,
  CONSTRAINT `fk_favorites_users`
    FOREIGN KEY (`user_id`)
    REFERENCES `real_estate_portal_db`.`Users` (`user_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_favorites_properties`
    FOREIGN KEY (`property_id`)
    REFERENCES `real_estate_portal_db`.`Properties` (`property_id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
